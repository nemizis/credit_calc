<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Кредитный калькулятор' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <span class="brand-mark">Кредитный калькулятор</span>
            <div>
                <h1>Кредитный калькулятор</h1>
                <p>Ипотека, автокредит, потребительский кредит и пенсионные накопления</p>
            </div>
        </div>
        <nav class="site-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
            <a href="{{ route('admin') }}" class="{{ request()->routeIs('admin') ? 'active' : '' }}">Администратор</a>
        </nav>
    </div>
</header>
<main class="container">
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <p>Учебный проект по ПМ.09. Земнович Р. Я. Группа ЭдИС-242/2.</p>
    </div>
</footer>
</body>
</html>
