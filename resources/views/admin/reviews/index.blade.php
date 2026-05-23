@extends('admin.layout')

@section('title', 'Модерация отзывов')

@section('page_title', 'Отзывы клиентов')

@section('content')

    @if(session('success'))
        <div class="alert alert-success admin-alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-stats-grid admin-stats-grid-4">

        <a href="{{ route('admin.reviews.index') }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['all'] }}</span>
                <p>Все отзывы</p>
            </div>
            <i class="bi bi-chat-square-text"></i>
        </a>

        <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['pending'] }}</span>
                <p>На модерации</p>
            </div>
            <i class="bi bi-hourglass-split"></i>
        </a>

        <a href="{{ route('admin.reviews.index', ['status' => 'approved']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['approved'] }}</span>
                <p>Одобрены</p>
            </div>
            <i class="bi bi-check-circle-fill"></i>
        </a>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['average_rating'] ?: '0.0' }}</span>
                <p>Средняя оценка</p>
            </div>
            <i class="bi bi-star-fill"></i>
        </div>

    </div>

    <div class="admin-card mt-4">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-funnel"></i>
                Фильтр отзывов
            </h2>
        </div>

        <form method="GET" action="{{ route('admin.reviews.index') }}" class="admin-filter-form">

            <div class="row g-3 align-items-end">

                <div class="col-lg-6">
                    <label for="search" class="form-label">
                        Поиск
                    </label>

                    <input type="text"
                           id="search"
                           name="search"
                           class="form-control"
                           value="{{ $search }}"
                           placeholder="Имя, email или текст отзыва">
                </div>

                <div class="col-lg-3">
                    <label for="status" class="form-label">
                        Статус
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">Все отзывы</option>

                        <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                            На модерации
                        </option>

                        <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>
                            Одобренные
                        </option>
                    </select>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-search me-1"></i>
                            Найти
                        </button>

                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>

            </div>

        </form>

    </div>

    <div class="admin-card mt-4">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-chat-square-heart"></i>
                Список отзывов
            </h2>

            <a href="{{ route('reviews.index') }}" target="_blank" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-up-right me-1"></i>
                Страница отзывов
            </a>
        </div>

        @if($reviews->count() > 0)

            <div class="admin-review-admin-list">

                @foreach($reviews as $review)

                    <div class="admin-review-admin-card">

                        <div class="admin-review-admin-header">

                            <div class="admin-review-user">

                                <div class="admin-review-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div>
                                    <h3>
                                        {{ $review->user_name ?? 'Пользователь удалён' }}
                                    </h3>

                                    <p>
                                        {{ $review->user_email ?? 'Email не указан' }}
                                    </p>
                                </div>

                            </div>

                            <div class="admin-review-status">

                                @if($review->is_approved)
                                    <span class="admin-small-badge success">
                                    Одобрен
                                </span>
                                @else
                                    <span class="admin-small-badge warning">
                                    На модерации
                                </span>
                                @endif

                            </div>

                        </div>

                        <div class="admin-review-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <i class="bi bi-star-fill"></i>
                                @else
                                    <i class="bi bi-star"></i>
                                @endif
                            @endfor

                            <span>
                            {{ $review->rating }} из 5
                        </span>
                        </div>

                        <div class="admin-review-text">
                            {{ $review->comment }}
                        </div>

                        <div class="admin-review-footer">

                            <div class="admin-muted">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $review->created_at ? \Carbon\Carbon::parse($review->created_at)->format('d.m.Y H:i') : 'Дата не указана' }}
                            </div>

                            <div class="admin-review-actions">

                                @if(!$review->is_approved)

                                    <form method="POST"
                                          action="{{ route('admin.reviews.approve', $review->id) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-check-lg me-1"></i>
                                            Одобрить
                                        </button>
                                    </form>

                                @else

                                    <form method="POST"
                                          action="{{ route('admin.reviews.moderate', $review->id) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-warning btn-sm">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                                            На модерацию
                                        </button>
                                    </form>

                                @endif

                                <form method="POST"
                                      action="{{ route('admin.reviews.destroy', $review->id) }}"
                                      onsubmit="return confirm('Вы уверены, что хотите удалить этот отзыв?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash me-1"></i>
                                        Удалить
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="pagination-wrapper">
                {{ $reviews->links() }}
            </div>

        @else

            <div class="admin-empty">
                <i class="bi bi-chat-square-text"></i>
                <p>Отзывы не найдены.</p>
            </div>

        @endif

    </div>

@endsection
