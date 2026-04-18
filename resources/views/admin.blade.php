@extends('layouts.app')

@section('content')
    <section class="section intro-grid">
        <div>
            <h2>Панель администратора</h2>
            <p>Управляйте калькуляторами и экспортируйте историю расчетов.</p>
        </div>
    </section>

    @if(session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif
    @if($error)
        <div class="alert error">{{ $error }}</div>
    @endif

    <section class="admin-grid">
        <div class="admin-panel">
            <h3>Список калькуляторов</h3>
            <table>
                <thead>
                    <tr><th>Код</th><th>Название</th><th>Ставка</th><th>Поля</th></tr>
                </thead>
                <tbody>
                    @foreach($calculators as $calculator)
                        <tr>
                            <td>{{ $calculator['key'] }}</td>
                            <td>{{ $calculator['title'] }}</td>
                            <td>{{ $calculator['rate'] }}%</td>
                            <td>{{ implode(', ', $calculator['fields']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h3>Добавить / изменить калькулятор</h3>
            <form action="{{ route('admin.save') }}" method="post" class="admin-form">
                @csrf
                <label>Код калькулятора
                    <input type="text" name="key" placeholder="mortgage" required>
                </label>
                <label>Название
                    <input type="text" name="title" placeholder="Ипотека" required>
                </label>
                <label>Описание
                    <input type="text" name="description" placeholder="Рассчёт ипотечного платежа">
                </label>
                <label>Годовая ставка (%)
                    <input type="text" name="rate" placeholder="9.6" required>
                </label>
                <label>Поля (каждое поле в строке)
                    <input type="text" name="fields[]" placeholder="cost" value="cost">
                    <input type="text" name="fields[]" placeholder="down_payment" value="down_payment">
                    <input type="text" name="fields[]" placeholder="years" value="years">
                </label>
                <button type="submit" class="primary-button">Сохранить</button>
            </form>

            <h3>Удалить калькулятор</h3>
            <form action="{{ route('admin.delete') }}" method="post">
                @csrf
                <label>Код калькулятора
                    <input type="text" name="key" placeholder="mortgage" required>
                </label>
                <button type="submit" class="secondary-button">Удалить</button>
            </form>
        </div>

        <div class="admin-panel">
            <div class="export-actions">
                <h3>История расчётов</h3>
                <a href="{{ route('admin.export') }}" class="primary-button">Экспорт в CSV</a>
            </div>
            <table class="results-table">
                <thead>
                    <tr><th>Дата</th><th>Калькулятор</th><th>Параметры</th><th>Результаты</th><th>Email</th></tr>
                </thead>
                <tbody>
                    @foreach($results as $row)
                        <tr>
                            <td>{{ $row['created_at'] ?? '' }}</td>
                            <td>{{ $row['calculator'] ?? '' }}</td>
                            <td><pre>{{ json_encode($row['input'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre></td>
                            <td><pre>{{ json_encode($row['output'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre></td>
                            <td>{{ $row['email'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
