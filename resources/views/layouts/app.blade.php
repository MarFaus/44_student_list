<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#0d6b57">
    <meta name="description" content="Список студентов учебного отдела: поиск, сортировка, добавление и удаление записей.">
    <title>@yield('title', 'Студенты') — Учебный отдел</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<a class="skip-link" href="#main">Перейти к содержимому</a>

<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand" href="{{ route('students.index') }}" aria-label="Студенты — к списку">
            <span class="brand__mark" aria-hidden="true">С</span>
            <span class="brand__text">
                <span class="brand__name">Студенты</span>
                <span class="brand__meta">Учебный отдел</span>
            </span>
        </a>

        <nav class="site-nav" aria-label="Основная навигация">
            <a class="site-nav__link {{ request()->routeIs('students.index') ? 'is-active' : '' }}"
               href="{{ route('students.index') }}"
               @if (request()->routeIs('students.index')) aria-current="page" @endif>
                Список
            </a>
            <a class="button button--primary button--sm" href="{{ route('students.create') }}">
                <span aria-hidden="true">+</span> Добавить
            </a>
        </nav>
    </div>
</header>

<main id="main" class="container page">
    @if (session('success'))
        <div class="flash" role="status">
            <span class="flash__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            </span>
            <p class="flash__text">{{ session('success') }}</p>
            <button class="flash__close" type="button" aria-label="Закрыть сообщение" data-dismiss-flash>&times;</button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container site-footer__inner">
        <p>Учебный отдел · демонстрационный проект по функциональному тестированию</p>
        <p class="muted">Laravel {{ Illuminate\Foundation\Application::VERSION }} · PHP {{ PHP_VERSION }}</p>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
