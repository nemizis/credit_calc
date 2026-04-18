<?php

namespace App\Services;

class CalculatorService
{
    private Storage $storage;

    public function __construct(Storage $storage)
    {
        $this->storage = $storage;
    }

    public function allCalculators(): array
    {
        return $this->storage->loadCalculators();
    }

    public function getCalculator(string $key): ?array
    {
        foreach ($this->allCalculators() as $calculator) {
            if ($calculator['key'] === $key) {
                return $calculator;
            }
        }

        return null;
    }

    public function calculate(string $key, array $input): array
    {
        $calculator = $this->getCalculator($key);
        if ($calculator === null) {
            return [
                'error' => 'Неизвестный тип калькулятора.',
            ];
        }

        $type = $calculator['key'];
        $rate = floatval($calculator['rate'] ?? 0);
        $result = [
            'calculator' => $calculator,
            'input' => $input,
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ];

        switch ($type) {
            case 'mortgage':
            case 'auto':
            case 'consumer':
                $cost = max(0, floatval($input['cost'] ?? 0));
                $downPayment = max(0, floatval($input['down_payment'] ?? 0));
                $years = max(1, intval($input['years'] ?? 1));
                $creditAmount = max(0, $cost - $downPayment);
                $months = $years * 12;
                $monthlyRate = $rate / 12 / 100;
                $factor = pow(1 + $monthlyRate, $months);
                $monthlyPayment = $factor > 1
                    ? ($creditAmount * $monthlyRate * $factor) / ($factor - 1)
                    : 0;
                $totalPayment = $monthlyPayment * $months;
                $totalInterest = $totalPayment - $creditAmount;

                $result['output'] = [
                    'credit_amount' => round($creditAmount, 2),
                    'monthly_payment' => round($monthlyPayment, 2),
                    'total_payment' => round($totalPayment, 2),
                    'total_interest' => round($totalInterest, 2),
                    'required_income' => round($monthlyPayment * 2.5, 2),
                    'monthly_rate' => round($monthlyRate, 6),
                    'months' => $months,
                ];
                break;
            case 'pension':
                $balance = max(0, floatval($input['balance'] ?? 0));
                $monthlyContribution = max(0, floatval($input['monthly_contribution'] ?? 0));
                $years = max(1, intval($input['years'] ?? 1));
                $annualRate = max(0, floatval($input['annual_rate'] ?? 7.0));
                $months = $years * 12;
                $monthlyRate = $annualRate / 12 / 100;
                $futureValue = $balance;
                for ($i = 0; $i < $months; $i++) {
                    $futureValue = ($futureValue + $monthlyContribution) * (1 + $monthlyRate);
                }

                $result['output'] = [
                    'final_balance' => round($futureValue, 2),
                    'total_contributions' => round($balance + $monthlyContribution * $months, 2),
                    'profit' => round($futureValue - $balance - $monthlyContribution * $months, 2),
                    'monthly_rate' => round($monthlyRate, 6),
                    'months' => $months,
                ];
                break;
            default:
                $result['error'] = 'Данный калькулятор ещё не настроен.';
                break;
        }

        return $result;
    }
}
