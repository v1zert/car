<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $settings['site_title'] ?? 'Автосервис')</title>

    <meta name="description"
          content="@yield('meta_description', $settings['meta_description'] ?? '')">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    {{-- кастом ксс --}}
    <link rel="stylesheet" href="{{ asset('public/css/site.css') }}">

    <style>
        body {
            padding-top: 80px;
            background: #f8f9fa;
        }

        @media (min-width: 992px) {
            body {
                padding-top: 120px;
            }
        }

        /* Верхняя полоса */
        .top-header {
            background-color: #212529;
            font-size: 0.9rem;
            z-index: 1030;
        }

        .top-header a {
            transition: opacity 0.2s;
        }

        .top-header a:hover {
            opacity: 0.8;
        }

        /* Навигация */
        .navbar {
            z-index: 1020;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            background-color: #fff;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: color 0.2s;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #dc3545 !important;
        }

        /* Центрирование меню */
        @media (min-width: 992px) {
            .navbar .collapse {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
            }

            .navbar-nav {
                flex: 1;
                justify-content: center;
            }

            .navbar-actions {
                display: flex;
                align-items: center;
                margin-left: auto;
            }
        }

        .mobile-call-btn {
            white-space: nowrap;
        }

        /* Футер */
        footer {
            border-top: 3px solid #dc3545;
        }

        .footer-links a {
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: #dc3545;
            padding-left: 3px;
        }

        footer .bi {
            transition: 0.2s;
        }

        footer a:hover .bi {
            color: #dc3545;
        }
    </style>
</head>

<body>

<header class="fixed-top">

    <!-- Верхняя полоса -->
    <div class="top-header d-none d-lg-block py-2">
        <div class="container d-flex justify-content-between align-items-center">

            <div class="text-white-50">
                <i class="bi bi-geo-alt-fill me-1"></i>

                {{ $settings['address'] ?? 'г. Ижевск, ул. Пушкинская, 268' }}
            </div>

            <div class="d-flex align-items-center">

                <a href="tel:{{ $settings['phone'] ?? '' }}"
                   class="text-white me-3 text-decoration-none">

                    <i class="bi bi-telephone-fill"></i>

                    {{ $settings['phone'] ?? '+7 (950) 173-40-18' }}
                </a>

                <a href="tel:{{ $settings['phone'] ?? '' }}"
                   class="btn btn-danger btn-sm">

                    Позвонить
                </a>
            </div>
        </div>
    </div>

    <!-- Навигация -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">

            <a class="navbar-brand text-danger" href="{{ url('/') }}">
                <i class="bi bi-tools"></i>

                {{ $settings['site_title'] ?? 'АвтоСервис' }}
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Меню">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <!-- Меню -->
                <ul class="navbar-nav mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}"
                           href="{{ route('home') }}">
                            Главная
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active fw-bold' : '' }}"
                           href="{{ route('about') }}">
                            О нас
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services.*') ? 'active fw-bold' : '' }}"
                           href="{{ route('services.index') }}">
                            Услуги
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('appointments.*') ? 'active fw-bold' : '' }}"
                           href="{{ route('appointments.create') }}">
                            Запись
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacts') ? 'active fw-bold' : '' }}"
                           href="{{ route('contacts') }}">
                            Контакты
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('articles.*') ? 'active fw-bold' : '' }}"
                           href="{{ route('articles.index') }}">
                            Полезные статьи
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reviews.*') ? 'active fw-bold' : '' }}"
                           href="{{ route('reviews.index') }}">
                            Отзывы
                        </a>
                    </li>
                </ul>

                <!-- Кнопки -->
                <div class="navbar-actions mt-2 mt-lg-0">

                    <a href="tel:{{ $settings['phone'] ?? '' }}"
                       class="btn btn-danger mobile-call-btn d-lg-none me-2">

                        <i class="bi bi-telephone-fill"></i>

                        Позвонить
                    </a>

                    @guest

                        <a href="{{ route('login') }}"
                           class="btn btn-outline-secondary me-2">
                            Войти
                        </a>

                        <a href="{{ route('register') }}"
                           class="btn btn-outline-danger">
                            Регистрация
                        </a>

                    @else

                        <div class="dropdown">

                            <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center"
                                    type="button"
                                    id="userDropdown"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">

                                <i class="bi bi-person-circle me-1"></i>

                                {{ Auth::user()->name }}
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="bi bi-person"></i>
                                        Личный кабинет
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('appointments.history') }}">
                                        <i class="bi bi-clock-history"></i>
                                        История записей
                                    </a>
                                </li>

                                @if(Auth::user()->role && Auth::user()->role->can_access_admin)

                                    <li><hr class="dropdown-divider"></li>

                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ url('/admin') }}"
                                           target="_blank">

                                            <i class="bi bi-shield-lock-fill"></i>

                                            Админ-панель
                                        </a>
                                    </li>

                                @endif

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right"></i>
                                            Выйти
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>

                    @endguest
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Контент -->
<main >
    @yield('content')
</main>

<!-- Футер -->
<footer class="bg-dark text-white pt-5 pb-3 mt-5">

    <div class="container">

        <div class="row g-4">

            <!-- О компании -->
            <div class="col-lg-6 col-md-6">

                <h5 class="fw-bold text-danger mb-3">
                    <i class="bi bi-tools"></i>

                    {{ $settings['site_title'] ?? 'АвтоСервис' }}
                </h5>

                <p class="text-white-50 mb-3">
                    Профессиональный ремонт и обслуживание автомобилей.
                    Качественный сервис, опытные мастера и честные цены.
                </p>

                <div class="d-flex gap-3">

                    <a href="#" class="text-white fs-5">
                        <i class="bi bi-telegram"></i>
                    </a>

                    <a href="#" class="text-white fs-5">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                    <a href="#" class="text-white fs-5">
                        <i class="bi bi-vk"></i>
                    </a>
                </div>
            </div>

            <!-- Навигация -->
            <div class="col-lg-3 col-md-6">

                <h5 class="fw-bold mb-3">
                    Навигация
                </h5>

                <ul class="list-unstyled footer-links">

                    <li class="mb-2">
                        <a href="{{ route('home') }}">Главная</a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('about') }}">О нас</a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('services.index') }}">Услуги</a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('contacts') }}">Контакты</a>
                    </li>
                </ul>
            </div>

            <!-- Контакты -->
            <div class="col-lg-3 col-md-6">

                <h5 class="fw-bold mb-3">
                    Контакты
                </h5>

                <p class="mb-2 text-white-50">
                    <i class="bi bi-geo-alt-fill text-danger me-2"></i>

                    {{ $settings['address'] ?? 'г. Ижевск, ул. Пушкинская, 268' }}
                </p>

                <p class="mb-2">

                    <a href="tel:{{ $settings['phone'] ?? '' }}"
                       class="text-white text-decoration-none">

                        <i class="bi bi-telephone-fill text-danger me-2"></i>

                        {{ $settings['phone'] ?? '+7 (950) 173-40-18' }}
                    </a>
                </p>

                <p class="text-white-50">
                    <i class="bi bi-clock-fill text-danger me-2"></i>

                    Ежедневно: 09:00 – 20:00
                </p>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center">

            <p class="mb-2 mb-lg-0 text-white-50">
                © {{ date('Y') }}
                {{ $settings['site_title'] ?? 'АвтоСервис' }}.
                Все права защищены.
            </p>

            <div class="text-white-50 small">
                Разработка и поддержка сайта
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
