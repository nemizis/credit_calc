@extends('layouts.app')

@section('content')
    <section class="section intro-grid">
        <div>
            <h2>Выберите калькулятор</h2>
            <p>Удобный сервис для расчета кредитов и пенсионных накоплений.</p>
        </div>
    </section>

    <section class="calculator-selection">
        @foreach($calculators as $calculator)
            <a href="{{ route('home', ['calculator' => $calculator['key']]) }}" class="calculator-card {{ $calculator['key'] === $selected ? 'active' : '' }}">
                <h3>{{ $calculator['title'] }}</h3>
                <p>{{ $calculator['description'] }}</p>
                <span>Ставка: {{ $calculator['rate'] }}%</span>
            </a>
        @endforeach
    </section>

    @if($message)
        <div class="alert success">{{ $message }}</div>
    @endif
    @if($error)
        <div class="alert error">{{ $error }}</div>
    @endif

    <section class="calculator-panel">
        <div class="calculator-form">
            <h2>{{ $calculators[array_search($selected, array_column($calculators, 'key'))]['title'] ?? 'Калькулятор' }}</h2>
            <p>{{ $calculators[array_search($selected, array_column($calculators, 'key'))]['description'] ?? '' }}</p>

            <form action="{{ route('calculate') }}" method="post">
                @csrf
                <input type="hidden" name="calculator" value="{{ $selected }}">
                @foreach($calculators[array_search($selected, array_column($calculators, 'key'))]['fields'] as $field)
                    <label>
                        {{ match($field) {
                            'cost' => 'Стоимость',
                            'down_payment' => 'Первоначальный взнос',
                            'years' => 'Срок (лет)',
                            'balance' => 'Текущий баланс',
                            'monthly_contribution' => 'Ежемесячный вклад',
                            'annual_rate' => 'Годовая доходность (%)',
                            default => ucfirst(str_replace('_', ' ', $field)),
                        } }}
                        <input
                            type="text"
                            name="{{ $field }}"
                            value="{{ old($field, $values[$field] ?? '') }}"
                            placeholder="{{ match($field) {
                                'cost' => '2 000 000',
                                'down_payment' => '500 000',
                                'years' => '20',
                                'balance' => '100 000',
                                'monthly_contribution' => '10 000',
                                'annual_rate' => '7.0',
                                default => '',
                            } }}"
                            required>
                    </label>
                @endforeach
                @if($selected === 'pension')
                    <label>
                        Годовая доходность (%)
                        <input type="text" name="annual_rate" value="{{ old('annual_rate', $values['annual_rate'] ?? 7.0) }}" placeholder="7.0" required>
                    </label>
                @endif
                <button type="submit" class="primary-button">Рассчитать</button>
            </form>

            <form action="{{ route('send') }}" method="post" class="email-form">
                @csrf
                <input type="hidden" name="calculator" value="{{ $selected }}">
                @foreach($calculators[array_search($selected, array_column($calculators, 'key'))]['fields'] as $field)
                    <input type="hidden" name="{{ $field }}" value="{{ old($field, $values[$field] ?? '') }}">
                @endforeach
                @if($selected === 'pension')
                    <input type="hidden" name="annual_rate" value="{{ old('annual_rate', $values['annual_rate'] ?? 7.0) }}">
                @endif
                <label>
                    Email для отправки результата
                    <input type="email" name="email" placeholder="email@example.com" required>
                </label>
                <button type="submit" class="secondary-button">Отправить на почту</button>
            </form>
        </div>

        <div class="calculator-result">
            @if(!empty($result['output']))
                <h2>Результаты</h2>
                <div class="result-grid">
                    @foreach($result['output'] as $name => $value)
                        <div class="result-item">
                            <span>{{ mb_convert_case(str_replace('_', ' ', $name), MB_CASE_TITLE, 'UTF-8') }}</span>
                            <strong>{{ number_format($value, 2, ',', ' ') }}</strong>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="info-box">
                <h3>Преимущества сервиса</h3>
                <ul>
                    <li>Простое вычисление платежей и доходности</li>
                    <li>Сохранение истории расчётов</li>
                    <li>Отправка результатов на email</li>
                    <li>Адаптивный интерфейс на Laravel</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
