<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Админ-панель')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="{{ asset('public/css/site.css') }}">
</head>

<body class="admin-body">

<div class="admin-wrapper">

    <aside class="admin-sidebar">

        <a href="{{ route('admin.dashboard') }}" class="admin-logo">
            <i class="bi bi-shield-lock-fill"></i>
            Админ-панель
        </a>

        <nav class="admin-menu">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                Главная
            </a>

            <a href="{{ route('admin.services.index') }}"
               class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="bi bi-wrench-adjustable"></i>
                Услуги
            </a>

            <a href="{{ route('admin.appointments.index') }}"
               class="{{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i>
                Записи
            </a>

            <a href="{{ route('admin.articles.index') }}"
               class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                Статьи
            </a>

            <a href="{{ route('admin.reviews.index') }}"
               class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <i class="bi bi-chat-square-heart"></i>
                Отзывы
            </a>

            <a href="{{ route('admin.promotions.index') }}"
               class="{{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
                <i class="bi bi-percent"></i>
                Акции
            </a>

        </nav>

        <div class="admin-sidebar-footer">
            <a href="{{ route('home') }}" class="btn btn-outline-light w-100">
                <i class="bi bi-house-door me-1"></i>
                На сайт
            </a>
        </div>

    </aside>

    <main class="admin-main">

        <header class="admin-header">

            <div>
                <h1>
                    @yield('page_title', 'Админ-панель')
                </h1>

                <p>
                    Управление сайтом автосервиса
                </p>
            </div>

            <div class="admin-user">

                <span>
                    <i class="bi bi-person-circle me-1"></i>
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        Выйти
                    </button>
                </form>

            </div>

        </header>

        <div class="admin-content">
            @yield('content')
        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
