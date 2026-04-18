<?php

namespace App\Http\Controllers;

use App\Services\CalculatorService;
use App\Services\Storage;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class CalculatorController extends Controller
{
    private CalculatorService $service;
    private Storage $storage;

    public function __construct(CalculatorService $service, Storage $storage)
    {
        $this->service = $service;
        $this->storage = $storage;
    }

    public function index(Request $request)
    {
        $calculators = $this->service->allCalculators();
        $selected = $request->query('calculator', $calculators[0]['key'] ?? 'mortgage');

        return view('calculators', [
            'calculators' => $calculators,
            'selected' => $selected,
            'result' => ['output' => []],
            'values' => [],
            'message' => null,
            'error' => null,
        ]);
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'calculator' => 'required|string',
        ]);

        $type = $request->input('calculator');
        $result = $this->service->calculate($type, $request->all());

        if (!empty($result['output'])) {
            $this->storage->saveResult([
                'calculator' => $type,
                'input' => $result['input'],
                'output' => $result['output'],
                'created_at' => $result['timestamp'],
            ]);
        }

        return view('calculators', [
            'calculators' => $this->service->allCalculators(),
            'selected' => $type,
            'result' => $result,
            'values' => $request->all(),
            'message' => null,
            'error' => $result['error'] ?? null,
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'calculator' => 'required|string',
            'email' => 'required|email',
        ]);

        $type = $request->input('calculator');
        $result = $this->service->calculate($type, $request->all());
        $email = $request->input('email');

        if (!empty($result['output'])) {
            $this->storage->saveResult([
                'calculator' => $type,
                'input' => $result['input'],
                'output' => $result['output'],
                'email' => $email,
                'created_at' => $result['timestamp'],
            ]);
        }

        $message = 'Результат отправлен на почту. Если почтовый драйвер не настроен, сообщение будет записано в лог.';

        return view('calculators', [
            'calculators' => $this->service->allCalculators(),
            'selected' => $type,
            'result' => $result,
            'values' => $request->all(),
            'message' => $message,
            'error' => $result['error'] ?? null,
        ]);
    }
}
