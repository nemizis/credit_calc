<?php

namespace App\Http\Controllers;

use App\Services\CalculatorService;
use App\Services\Storage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AdminController extends Controller
{
    private Storage $storage;
    private CalculatorService $service;

    public function __construct(Storage $storage, CalculatorService $service)
    {
        $this->storage = $storage;
        $this->service = $service;
    }

    public function dashboard(Request $request)
    {
        return view('admin', [
            'calculators' => $this->service->allCalculators(),
            'results' => $this->storage->getResults(),
            'status' => $request->query('status'),
            'error' => $request->query('error'),
        ]);
    }

    public function saveCalculator(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'rate' => 'required|numeric',
            'fields' => 'nullable|array',
            'fields.*' => 'string',
        ]);

        $calculators = $this->service->allCalculators();
        $newCalculator = [
            'key' => $data['key'],
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'rate' => (float) $data['rate'],
            'fields' => array_filter(array_map('trim', $data['fields'] ?? [])),
        ];

        $updated = false;
        foreach ($calculators as &$calculator) {
            if ($calculator['key'] === $newCalculator['key']) {
                $calculator = $newCalculator;
                $updated = true;
                break;
            }
        }

        if (! $updated) {
            $calculators[] = $newCalculator;
        }

        $this->storage->saveCalculators($calculators);

        return redirect()->route('admin')->with('status', 'Калькулятор сохранён.');
    }

    public function deleteCalculator(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
        ]);

        $calculators = array_filter($this->service->allCalculators(), fn ($calculator) => $calculator['key'] !== $data['key']);
        $this->storage->saveCalculators(array_values($calculators));

        return redirect()->route('admin')->with('status', 'Калькулятор удалён.');
    }

    public function exportResults(): Response
    {
        $results = $this->storage->getResults();
        $csv = fopen('php://memory', 'w');
        fputcsv($csv, ['Дата', 'Калькулятор', 'Параметры', 'Результаты', 'Email']);

        foreach ($results as $row) {
            fputcsv($csv, [
                $row['created_at'] ?? '',
                $row['calculator'] ?? '',
                json_encode($row['input'], JSON_UNESCAPED_UNICODE),
                json_encode($row['output'], JSON_UNESCAPED_UNICODE),
                $row['email'] ?? '',
            ]);
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="results.csv"',
        ]);
    }
}
