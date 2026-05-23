@extends('layouts.app')

@section('title', 'Отзывы клиентов')

@section('meta_description', 'Отзывы клиентов автосервиса о качестве ремонта, диагностики и обслуживания автомобилей.')

@section('content')

    <section class="page-hero reviews-hero">
        <div class="container">
            <div class="row align-items-center g-4">

                <div class="col-lg-8">
                    <div class="page-hero-content">
                    <span class="section-badge">
                        <i class="bi bi-chat-square-heart"></i>
                        Отзывы клиентов
                    </span>

                        <h1>
                            Отзывы о нашем автосервисе
                        </h1>

                        <p>
                            Здесь клиенты делятся впечатлениями о качестве ремонта,
                            диагностике, обслуживании и работе специалистов.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="#review-form" class="btn btn-danger btn-lg">
                        <i class="bi bi-pencil-square me-1"></i>
                        Оставить отзыв
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section class="reviews-section">
        <div class="container">

            @if(session('success'))
                <div class="alert alert-success reviews-alert">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger reviews-alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger reviews-alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Проверьте правильность заполнения формы.
                </div>
            @endif

            <div class="row g-4 mb-5">

                <div class="col-lg-4 col-md-6">
                    <div class="review-stat-card">
                        <i class="bi bi-chat-dots"></i>
                        <span>{{ $stats['count'] }}</span>
                        <p>Одобренных отзывов</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="review-stat-card">
                        <i class="bi bi-star-fill"></i>
                        <span>{{ $stats['average'] ?: '5.0' }}</span>
                        <p>Средняя оценка</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <div class="review-stat-card">
                        <i class="bi bi-award-fill"></i>
                        <span>{{ $stats['five_stars'] }}</span>
                        <p>Оценок на 5 звёзд</p>
                    </div>
                </div>

            </div>

            <div class="row g-4">

                <div class="col-lg-8">

                    <div class="reviews-list-wrapper">

                        <div class="section-title-left">
                        <span class="section-badge light">
                            <i class="bi bi-list-stars"></i>
                            Мнения клиентов
                        </span>

                            <h2>
                                Последние отзывы
                            </h2>
                        </div>

                        @if($reviews->count() > 0)

                            <div class="row g-4">

                                @foreach($reviews as $review)

                                    <div class="col-md-6">
                                        <article class="review-card h-100">

                                            <div class="review-card-header">

                                                <div class="review-user-icon">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>

                                                <div>
                                                    <h3>
                                                        {{ $review->user_name }}
                                                    </h3>

                                                    <p>
                                                        {{ $review->created_at ? \Carbon\Carbon::parse($review->created_at)->format('d.m.Y') : 'Дата не указана' }}
                                                    </p>
                                                </div>

                                            </div>

                                            <div class="review-rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $review->rating)
                                                        <i class="bi bi-star-fill"></i>
                                                    @else
                                                        <i class="bi bi-star"></i>
                                                    @endif
                                                @endfor
                                            </div>

                                            <p class="review-text">
                                                {{ $review->comment }}
                                            </p>

                                        </article>
                                    </div>

                                @endforeach

                            </div>

                            <div class="pagination-wrapper">
                                {{ $reviews->links() }}
                            </div>

                        @else

                            <div class="empty-block">
                                <div class="empty-icon">
                                    <i class="bi bi-chat-square-text"></i>
                                </div>

                                <h2>
                                    Отзывов пока нет
                                </h2>

                                <p>
                                    Будьте первым, кто поделится впечатлением об автосервисе.
                                </p>
                            </div>

                        @endif

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="review-form-card" id="review-form">

                        <h2>
                            <i class="bi bi-pencil-square"></i>
                            Оставить отзыв
                        </h2>

                        @auth

                            @if($myPendingReviewsCount > 0)
                                <div class="alert alert-warning">
                                    <i class="bi bi-clock-history me-1"></i>
                                    У вас есть отзыв, который ожидает модерации.
                                </div>
                            @endif

                            <form method="POST" action="{{ route('reviews.store') }}" class="review-form">
                                @csrf

                                <div class="mb-3">
                                    <label for="rating" class="form-label">
                                        Оценка
                                    </label>

                                    <select name="rating"
                                            id="rating"
                                            class="form-select @error('rating') is-invalid @enderror">

                                        <option value="">
                                            Выберите оценку
                                        </option>

                                        <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>
                                            5 — Отлично
                                        </option>

                                        <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>
                                            4 — Хорошо
                                        </option>

                                        <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>
                                            3 — Нормально
                                        </option>

                                        <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>
                                            2 — Плохо
                                        </option>

                                        <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>
                                            1 — Очень плохо
                                        </option>

                                    </select>

                                    @error('rating')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="comment" class="form-label">
                                        Текст отзыва
                                    </label>

                                    <textarea name="comment"
                                              id="comment"
                                              rows="6"
                                              class="form-control @error('comment') is-invalid @enderror"
                                              placeholder="Расскажите, что вам понравилось или что можно улучшить">{{ old('comment') }}</textarea>

                                    @error('comment')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-send me-1"></i>
                                    Отправить отзыв
                                </button>

                                <p class="review-form-note">
                                    Отзыв появится на сайте после проверки администратором.
                                </p>

                            </form>

                        @else

                            <div class="review-auth-box">
                                <div class="review-auth-icon">
                                    <i class="bi bi-lock-fill"></i>
                                </div>

                                <h3>
                                    Войдите в аккаунт
                                </h3>

                                <p>
                                    Чтобы оставить отзыв, нужно авторизоваться на сайте.
                                </p>

                                <div class="d-grid gap-2">
                                    <a href="{{ route('login') }}" class="btn btn-danger">
                                        Войти
                                    </a>

                                    <a href="{{ route('register') }}" class="btn btn-outline-danger">
                                        Зарегистрироваться
                                    </a>
                                </div>
                            </div>

                        @endauth

                    </div>

                    <div class="review-info-card mt-4">

                        <h3>
                            <i class="bi bi-shield-check"></i>
                            Модерация отзывов
                        </h3>

                        <p>
                            Мы публикуем отзывы после проверки, чтобы на сайте не было спама
                            и некорректных сообщений.
                        </p>

                    </div>

                </div>

            </div>

        </div>
    </section>

@endsection
