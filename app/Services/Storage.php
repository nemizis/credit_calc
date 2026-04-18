<?php

namespace App\Services;

class Storage
{
    private string $basePath;

    public function __construct()
    {
        $this->basePath = base_path('data');
        if (!is_dir($this->basePath)) {
            mkdir($this->basePath, 0777, true);
        }
    }

    public function loadCalculators(): array
    {
        $path = $this->basePath . '/calculators.json';
        if (!file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true) ?: [];
    }

    public function saveCalculators(array $calculators): bool
    {
        $path = $this->basePath . '/calculators.json';

        return file_put_contents($path, json_encode($calculators, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    }

    public function getResults(): array
    {
        $path = $this->basePath . '/results.json';
        if (!file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true) ?: [];
    }

    public function saveResult(array $result): bool
    {
        $results = $this->getResults();
        $results[] = $result;

        return file_put_contents(
            $this->basePath . '/results.json',
            json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        ) !== false;
    }
}
