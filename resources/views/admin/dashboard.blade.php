@extends('admin.layout')

@section('title', 'Админ-панель')

@section('page_title', 'Панель управления')

@section('content')

    @php
        $statusLabels = [
            'pending' => 'Ожидает',
            'confirmed' => 'Подтверждена',
            'completed' => 'Выполнена',
            'cancelled' => 'Отменена',
        ];

        $statusClasses = [
            'pending' => 'status-pending',
            'confirmed' => 'status-confirmed',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
        ];
    @endphp

    <div class="admin-stats-grid">

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['users'] }}</span>
                <p>Пользователей</p>
            </div>
            <i class="bi bi-people-fill"></i>
        </div>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['services'] }}</span>
                <p>Услуг</p>
            </div>
            <i class="bi bi-tools"></i>
        </div>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['appointments'] }}</span>
                <p>Всего записей</p>
            </div>
            <i class="bi bi-calendar-check-fill"></i>
        </div>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['pending_appointments'] }}</span>
                <p>Ожидают подтверждения</p>
            </div>
            <i class="bi bi-hourglass-split"></i>
        </div>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['published_articles'] }}</span>
                <p>Опубликованных статей</p>
            </div>
            <i class="bi bi-journal-text"></i>
        </div>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['pending_reviews'] }}</span>
                <p>Отзывов на модерации</p>
            </div>
            <i class="bi bi-chat-square-dots"></i>
        </div>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['subscribers'] }}</span>
                <p>Подписчиков</p>
            </div>
            <i class="bi bi-envelope-fill"></i>
        </div>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['active_promotions'] }}</span>
                <p>Активных акций</p>
            </div>
            <i class="bi bi-percent"></i>
        </div>

    </div>

    <div class="row g-4 mt-2">

        <div class="col-lg-8">

            <div class="admin-card">

                <div class="admin-card-header">
                    <h2>
                        <i class="bi bi-calendar-event"></i>
                        Последние записи
                    </h2>

                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-danger btn-sm">
                        Все записи
                    </a>
                </div>

                @if($latestAppointments->count() > 0)

                    <div class="table-responsive">
                        <table class="table admin-table align-middle">

                            <thead>
                            <tr>
                                <th>Клиент</th>
                                <th>Услуга</th>
                                <th>Дата</th>
                                <th>Время</th>
                                <th>Статус</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach($latestAppointments as $appointment)

                                <tr>
                                    <td>
                                        <strong>{{ $appointment->user_name }}</strong>

                                        @if($appointment->user_phone)
                                            <div class="admin-muted">
                                                {{ $appointment->user_phone }}
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $appointment->service_title }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y') }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                    </td>

                                    <td>
                                        <span class="status-badge {{ $statusClasses[$appointment->status] ?? '' }}">
                                            {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                                        </span>
                                    </td>
                                </tr>

                            @endforeach
                            </tbody>

                        </table>
                    </div>

                @else

                    <div class="admin-empty">
                        <i class="bi bi-calendar-x"></i>
                        <p>Записей пока нет.</p>
                    </div>

                @endif

            </div>

        </div>

        <div class="col-lg-4">

            <div class="admin-card">

                <div class="admin-card-header">
                    <h2>
                        <i class="bi bi-chat-square-heart"></i>
                        Новые отзывы
                    </h2>
                </div>

                @if($latestReviews->count() > 0)

                    <div class="admin-review-list">

                        @foreach($latestReviews as $review)

                            <div class="admin-review-item">

                                <div class="admin-review-top">
                                    <strong>{{ $review->user_name }}</strong>

                                    @if($review->is_approved)
                                        <span class="admin-small-badge success">Одобрен</span>
                                    @else
                                        <span class="admin-small-badge warning">Модерация</span>
                                    @endif
                                </div>

                                <div class="admin-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($review->comment, 90) }}
                                </p>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="admin-empty">
                        <i class="bi bi-chat-square-text"></i>
                        <p>Отзывов пока нет.</p>
                    </div>

                @endif

            </div>

        </div>

    </div>

    <div class="admin-card mt-4">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-grid-1x2-fill"></i>
                Быстрые действия
            </h2>
        </div>

        <div class="admin-actions-grid">

            <a href="{{ route('admin.services.create') }}" class="admin-action-card">
                <i class="bi bi-plus-circle"></i>
                <span>Добавить услугу</span>
            </a>

            <a href="{{ route('admin.articles.create') }}" class="admin-action-card">
                <i class="bi bi-journal-plus"></i>
                <span>Добавить статью</span>
            </a>

            <a href="{{ route('admin.appointments.index') }}" class="admin-action-card">
                <i class="bi bi-calendar-check"></i>
                <span>Управлять записями</span>
            </a>

            <a href="{{ route('admin.reviews.index') }}" class="admin-action-card">
                <i class="bi bi-chat-square-check"></i>
                <span>Модерация отзывов</span>
            </a>

            <a href="{{ route('admin.promotions.create') }}" class="admin-action-card">
                <i class="bi bi-percent"></i>
                <span>Создать акцию</span>
            </a>

            <a href="{{ route('admin.services.index') }}" class="admin-action-card">
                <i class="bi bi-wrench-adjustable"></i>
                <span>Все услуги</span>
            </a>

        </div>

    </div>

@endsection
