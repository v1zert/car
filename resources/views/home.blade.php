@extends('layouts.app')

@section('title', $settings['site_title'] ?? 'Автосервис')

@section('meta_description', $settings['meta_description'] ?? 'Профессиональный автосервис: диагностика, ремонт, техническое обслуживание и онлайн-запись.')

@section('content')

    <section class="home-hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-7">

                    <div class="home-hero-content">

                    <span class="section-badge">
                        <i class="bi bi-tools"></i>
                        Профессиональный автосервис
                    </span>

                        <h1>
                            Ремонт и обслуживание автомобилей с гарантией качества
                        </h1>

                        <p>
                            Выполняем диагностику, техническое обслуживание и ремонт.
                            Запишитесь онлайн и выберите удобное время посещения.
                        </p>

                        <div class="home-hero-actions">

                            <a href="{{ route('appointments.create') }}" class="btn btn-danger btn-lg">
                                <i class="bi bi-calendar-check me-1"></i>
                                Записаться онлайн
                            </a>

                            <a href="tel:{{ $settings['phone'] ?? '' }}" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-telephone-fill me-1"></i>
                                Позвонить
                            </a>

                        </div>

                        <div class="home-hero-info">

                            <div>
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>{{ $settings['address'] ?? 'Адрес уточняется' }}</span>
                            </div>

                            <div>
                                <i class="bi bi-clock-fill"></i>
                                <span>{{ $settings['working_hours'] ?? 'График работы уточняется' }}</span>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="home-hero-card">

                        <div class="hero-card-icon">
                            <i class="bi bi-car-front-fill"></i>
                        </div>

                        <h2>
                            Быстрая запись на сервис
                        </h2>

                        <p>
                            Выберите услугу, дату и время. После отправки заявки менеджер подтвердит запись.
                        </p>

                        <div class="hero-card-list">

                            <div>
                                <i class="bi bi-check-circle-fill"></i>
                                Диагностика автомобиля
                            </div>

                            <div>
                                <i class="bi bi-check-circle-fill"></i>
                                Плановое техническое обслуживание
                            </div>

                            <div>
                                <i class="bi bi-check-circle-fill"></i>
                                Ремонт и замена деталей
                            </div>

                        </div>

                        <a href="{{ route('appointments.create') }}" class="btn btn-danger w-100">
                            Оформить запись
                        </a>

                    </div>

                </div>

            </div>
        </div>
    </section>

    <section class="home-stats-section">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-3 col-md-6">
                    <div class="home-stat-card">
                        <i class="bi bi-wrench-adjustable-circle"></i>
                        <span>{{ $stats['services_count'] }}</span>
                        <p>Активных услуг</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="home-stat-card">
                        <i class="bi bi-check2-circle"></i>
                        <span>{{ $stats['completed_count'] }}</span>
                        <p>Выполненных записей</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="home-stat-card">
                        <i class="bi bi-chat-square-heart"></i>
                        <span>{{ $stats['reviews_count'] }}</span>
                        <p>Отзывов клиентов</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="home-stat-card">
                        <i class="bi bi-star-fill"></i>
                        <span>{{ $stats['average_rating'] ?: '5.0' }}</span>
                        <p>Средняя оценка</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @if($promotions->count() > 0)

        <section class="home-section">
            <div class="container">

                <div class="section-header">
            <span class="section-badge light">
                <i class="bi bi-percent"></i>
                Акции
            </span>

                    <h2>
                        Актуальные предложения
                    </h2>

                    <p>
                        Следите за выгодными предложениями и специальными условиями обслуживания.
                    </p>
                </div>

                <div class="row g-4">

                    @foreach($promotions as $promotion)

                        <div class="col-lg-4 col-md-6">
                            <div class="promotion-card h-100">

                                <div class="promotion-image">

                                    @if($promotion->image)

                                        <img src="{{ asset('public/img/' . $promotion->image) }}" alt="{{ $promotion->title }}">

                                    @else

                                        <div class="promotion-placeholder">
                                            <i class="bi bi-percent"></i>
                                        </div>

                                    @endif

                                </div>

                                <div class="promotion-body">

                                    <div class="promotion-date">
                                        <i class="bi bi-calendar3"></i>

                                        с {{ \Carbon\Carbon::parse($promotion->start_date)->format('d.m.Y') }}

                                        @if($promotion->end_date)
                                            до {{ \Carbon\Carbon::parse($promotion->end_date)->format('d.m.Y') }}
                                        @endif
                                    </div>

                                    <h3>
                                        {{ $promotion->title }}
                                    </h3>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($promotion->description), 130) }}
                                    </p>

                                    <a href="{{ route('appointments.create') }}" class="btn btn-outline-danger w-100">
                                        Воспользоваться
                                    </a>

                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

            </div>
        </section>

    @endif

    <section class="home-section services-preview-section">
        <div class="container">

            <div class="section-header">
            <span class="section-badge light">
                <i class="bi bi-wrench-adjustable"></i>
                Услуги
            </span>

                <h2>
                    Популярные услуги автосервиса
                </h2>

                <p>
                    Основные направления ремонта и обслуживания автомобилей.
                </p>
            </div>

            @if($services->count() > 0)

                <div class="row g-4">

                    @foreach($services as $service)

                        <div class="col-lg-4 col-md-6">
                            <div class="service-preview-card h-100">

                                <div class="service-preview-image">

                                    @if($service->image)

                                        <img src="{{ asset('public/img/' . $service->image) }}" alt="{{ $service->title }}">

                                    @else

                                        <div class="service-preview-placeholder">
                                            <i class="bi bi-tools"></i>
                                        </div>

                                    @endif

                                </div>

                                <div class="service-preview-body">

                                    <h3>
                                        {{ $service->title }}
                                    </h3>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 120) }}
                                    </p>

                                    <div class="service-preview-bottom">

                                        <strong>
                                            от {{ number_format($service->price, 0, '.', ' ') }} ₽
                                        </strong>

                                        <a href="{{ route('services.index') }}" class="service-more-link">
                                            Подробнее
                                            <i class="bi bi-arrow-right"></i>
                                        </a>

                                    </div>

                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('services.index') }}" class="btn btn-danger btn-lg">
                        Все услуги
                    </a>
                </div>

            @else

                <div class="empty-block">
                    <div class="empty-icon">
                        <i class="bi bi-tools"></i>
                    </div>

                    <h2>Услуги пока не добавлены</h2>

                    <p>
                        После добавления услуг в базе данных они появятся на главной странице.
                    </p>
                </div>

            @endif

        </div>
    </section>

    <section class="home-process-section">
        <div class="container">

            <div class="section-header">
            <span class="section-badge light">
                <i class="bi bi-list-check"></i>
                Как мы работаем
            </span>

                <h2>
                    Запись на обслуживание в 4 шага
                </h2>

                <p>
                    Простой и понятный процесс обращения в автосервис.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-lg-3 col-md-6">
                    <div class="process-card">
                        <span>01</span>
                        <i class="bi bi-ui-checks-grid"></i>
                        <h3>Выбор услуги</h3>
                        <p>Клиент выбирает подходящую услугу из каталога.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="process-card">
                        <span>02</span>
                        <i class="bi bi-calendar-event"></i>
                        <h3>Дата и время</h3>
                        <p>Указывается удобное время посещения сервиса.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="process-card">
                        <span>03</span>
                        <i class="bi bi-telephone-outbound"></i>
                        <h3>Подтверждение</h3>
                        <p>Менеджер подтверждает запись и детали обращения.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="process-card">
                        <span>04</span>
                        <i class="bi bi-car-front"></i>
                        <h3>Обслуживание</h3>
                        <p>Мастера выполняют диагностику или ремонт автомобиля.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="home-cta-section">
        <div class="container">
            <div class="home-cta-card">
                <div>
                <span class="section-badge">
                    <i class="bi bi-calendar-check"></i>
                    Онлайн-запись
                </span>

                    <h2>
                        Нужна диагностика или ремонт?
                    </h2>

                    <p>
                        Оставьте заявку на обслуживание автомобиля или позвоните менеджеру.
                    </p>
                </div>

                <div class="home-cta-actions">

                    <a href="{{ route('appointments.create') }}" class="btn btn-danger btn-lg">
                        Записаться
                    </a>

                    <a href="tel:{{ $settings['phone'] ?? '' }}" class="btn btn-outline-light btn-lg">
                        Позвонить
                    </a>

                </div>
            </div>
        </div>
    </section>

    @if($articles->count() > 0)

        <section class="home-section">
            <div class="container">

                <div class="section-header">
            <span class="section-badge light">
                <i class="bi bi-journal-text"></i>
                Статьи
            </span>

                    <h2>
                        Полезные статьи
                    </h2>

                    <p>
                        Советы по уходу за автомобилем и профилактике неисправностей.
                    </p>
                </div>

                <div class="row g-4">

                    @foreach($articles as $article)

                        <div class="col-lg-4 col-md-6">
                            <article class="home-article-card h-100">

                                <div class="home-article-image">

                                    @if($article->image)

                                        <img src="{{ asset('public/img/' . $article->image) }}" alt="{{ $article->title }}">

                                    @else

                                        <div class="home-article-placeholder">
                                            <i class="bi bi-journal-text"></i>
                                        </div>

                                    @endif

                                </div>

                                <div class="home-article-body">

                                    @if($article->published_at)
                                        <div class="home-article-date">
                                            <i class="bi bi-calendar3"></i>
                                            {{ \Carbon\Carbon::parse($article->published_at)->format('d.m.Y') }}
                                        </div>
                                    @endif

                                    <h3>
                                        <a href="{{ route('articles.show', $article->slug) }}">
                                            {{ $article->title }}
                                        </a>
                                    </h3>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                                    </p>

                                    <a href="{{ route('articles.show', $article->slug) }}" class="article-link">
                                        Читать далее
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </div>

                            </article>
                        </div>

                    @endforeach

                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('articles.index') }}" class="btn btn-outline-danger btn-lg">
                        Все статьи
                    </a>
                </div>

            </div>
        </section>

    @endif

    @if($reviews->count() > 0)

        <section class="home-section reviews-preview-section">
            <div class="container">

                <div class="section-header">
            <span class="section-badge light">
                <i class="bi bi-chat-dots"></i>
                Отзывы
            </span>

                    <h2>
                        Что говорят клиенты
                    </h2>

                    <p>
                        Реальные впечатления клиентов после обслуживания.
                    </p>
                </div>

                <div class="row g-4">

                    @foreach($reviews as $review)

                        <div class="col-lg-4 col-md-6">
                            <div class="review-preview-card h-100">

                                <div class="review-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>

                                <p>
                                    “{{ \Illuminate\Support\Str::limit(strip_tags($review->comment), 160) }}”
                                </p>

                                <div class="review-author">
                                    <div>
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                    <span>
                                {{ $review->user_name }}
                            </span>
                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('reviews.index') }}" class="btn btn-outline-danger btn-lg">
                        Все отзывы
                    </a>
                </div>

            </div>
        </section>

    @endif

    <section class="subscribe-section">
        <div class="container">

            <div class="subscribe-card">

                <div class="subscribe-content">

                <span class="section-badge">
                    <i class="bi bi-envelope-paper"></i>
                    Подписка
                </span>

                    <h2>
                        Получайте новости и акции автосервиса
                    </h2>

                    <p>
                        Подпишитесь, чтобы узнавать о выгодных предложениях и полезных советах по уходу за автомобилем.
                    </p>

                </div>

                <div class="subscribe-form-wrapper">

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('subscribe') }}" class="subscribe-form">
                        @csrf

                        <div class="input-group">
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="Введите ваш email">

                            <button type="submit" class="btn btn-danger">
                                Подписаться
                            </button>
                        </div>

                        @error('email')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                        @enderror

                    </form>

                </div>

            </div>

        </div>
    </section>

    <section class="home-contact-section">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="contact-mini-card">
                        <i class="bi bi-telephone-fill"></i>
                        <h3>Телефон</h3>
                        <a href="tel:{{ $settings['phone'] ?? '' }}">
                            {{ $settings['phone'] ?? 'Телефон не указан' }}
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="contact-mini-card">
                        <i class="bi bi-geo-alt-fill"></i>
                        <h3>Адрес</h3>
                        <p>{{ $settings['address'] ?? 'Адрес не указан' }}</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="contact-mini-card">
                        <i class="bi bi-clock-fill"></i>
                        <h3>Режим работы</h3>
                        <p>{{ $settings['working_hours'] ?? 'График не указан' }}</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
