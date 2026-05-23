@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('meta_description', 'Личный кабинет клиента автосервиса: личные данные, ближайшая запись, история записей и статусы обслуживания.')

@section('content')

    @php
        $statusLabels = [
            'pending' => 'Ожидает подтверждения',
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

    <section class="page-hero profile-hero">
        <div class="container">
            <div class="row align-items-center g-4">

                <div class="col-lg-8">
                    <div class="page-hero-content">
                    <span class="section-badge">
                        <i class="bi bi-person-circle"></i>
                        Личный кабинет
                    </span>

                        <h1>
                            Здравствуйте, {{ $user->name }}
                        </h1>

                        <p>
                            Здесь можно посмотреть свои данные, ближайшую запись,
                            историю посещений и статусы обслуживания автомобиля.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('appointments.create') }}" class="btn btn-danger btn-lg">
                        <i class="bi bi-calendar-check me-1"></i>
                        Новая запись
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section class="profile-section">
        <div class="container">

            @if(session('success'))
                <div class="alert alert-success profile-alert">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger profile-alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="row g-4">

                <div class="col-lg-4">

                    <div class="profile-card profile-user-card">

                        <div class="profile-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>

                        <h2>
                            {{ $user->name }}
                        </h2>

                        <p>
                            {{ $user->email }}
                        </p>

                        <div class="profile-user-info">
                            @if($user->can_access_admin)
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger w-100 mt-3">
                                    <i class="bi bi-shield-lock-fill me-1"></i>
                                    Админ-панель
                                </a>
                            @endif

                            <div>
                            <span>
                                Телефон
                            </span>

                                <strong>
                                    {{ $user->phone ?: 'Не указан' }}
                                </strong>
                            </div>

                            <div>
                            <span>
                                Роль
                            </span>

                                <strong>
                                    {{ $user->role_name === 'admin' ? 'Администратор' : ($user->role_name === 'manager' ? 'Менеджер' : 'Клиент') }}
                                </strong>
                            </div>

                            <div>
                            <span>
                                Дата регистрации
                            </span>

                                <strong>
                                    {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('d.m.Y') : '—' }}
                                </strong>
                            </div>

                        </div>

                    </div>

                    <div class="profile-card mt-4">

                        <h3 class="profile-card-title">
                            <i class="bi bi-speedometer2"></i>
                            Статистика
                        </h3>

                        <div class="profile-stats">

                            <div class="profile-stat-item">
                                <span>{{ $stats['total'] }}</span>
                                <p>Всего записей</p>
                            </div>

                            <div class="profile-stat-item">
                                <span>{{ $stats['pending'] }}</span>
                                <p>Ожидают</p>
                            </div>

                            <div class="profile-stat-item">
                                <span>{{ $stats['confirmed'] }}</span>
                                <p>Подтверждены</p>
                            </div>

                            <div class="profile-stat-item">
                                <span>{{ $stats['completed'] }}</span>
                                <p>Выполнены</p>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-lg-8">

                    <div class="profile-card">

                        <h3 class="profile-card-title">
                            <i class="bi bi-pencil-square"></i>
                            Редактирование данных
                        </h3>

                        <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="name" class="form-label">
                                        Имя
                                    </label>

                                    <input type="text"
                                           id="name"
                                           name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}">

                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">
                                        Email
                                    </label>

                                    <input type="email"
                                           id="email"
                                           name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}">

                                    @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label">
                                        Телефон
                                    </label>

                                    <input type="text"
                                           id="phone"
                                           name="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $user->phone) }}"
                                           placeholder="+7 (999) 123-45-67">

                                    @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 d-flex align-items-end">
                                    <button type="submit" class="btn btn-danger w-100">
                                        <i class="bi bi-save me-1"></i>
                                        Сохранить изменения
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>

                    <div class="profile-card mt-4">

                        <h3 class="profile-card-title">
                            <i class="bi bi-calendar-event"></i>
                            Ближайшая запись
                        </h3>

                        @if($nearestAppointment)

                            <div class="nearest-appointment">

                                <div class="nearest-appointment-date">
                                <span>
                                    {{ \Carbon\Carbon::parse($nearestAppointment->appointment_date)->format('d') }}
                                </span>

                                    <p>
                                        {{ \Carbon\Carbon::parse($nearestAppointment->appointment_date)->translatedFormat('M') }}
                                    </p>
                                </div>

                                <div class="nearest-appointment-info">

                                    <h4>
                                        {{ $nearestAppointment->service_title }}
                                    </h4>

                                    <p>
                                        <i class="bi bi-clock"></i>
                                        {{ \Carbon\Carbon::parse($nearestAppointment->appointment_time)->format('H:i') }}

                                        <span class="mx-2">•</span>

                                        <i class="bi bi-cash-stack"></i>
                                        {{ number_format($nearestAppointment->service_price, 0, '.', ' ') }} ₽
                                    </p>

                                    <span class="status-badge {{ $statusClasses[$nearestAppointment->status] ?? '' }}">
                                    {{ $statusLabels[$nearestAppointment->status] ?? $nearestAppointment->status }}
                                </span>

                                </div>

                                <div class="nearest-appointment-action">

                                    <form method="POST"
                                          action="{{ route('appointments.cancel', $nearestAppointment->id) }}"
                                          onsubmit="return confirm('Вы уверены, что хотите отменить запись?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            Отменить
                                        </button>
                                    </form>

                                </div>

                            </div>

                        @else

                            <div class="empty-mini-block">
                                <i class="bi bi-calendar-x"></i>

                                <div>
                                    <h4>
                                        Ближайших записей нет
                                    </h4>

                                    <p>
                                        Вы можете записаться на обслуживание в удобное время.
                                    </p>
                                </div>

                                <a href="{{ route('appointments.create') }}" class="btn btn-danger">
                                    Записаться
                                </a>
                            </div>

                        @endif

                    </div>

                    <div class="profile-card mt-4">

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">

                            <h3 class="profile-card-title mb-0">
                                <i class="bi bi-clock-history"></i>
                                Последние записи
                            </h3>

                            <a href="{{ route('appointments.history') }}" class="btn btn-outline-secondary btn-sm">
                                Смотреть всю историю
                            </a>

                        </div>

                        @if($recentAppointments->count() > 0)

                            <div class="appointments-list">

                                @foreach($recentAppointments as $appointment)

                                    <div class="appointment-list-item">

                                        <div>
                                            <h4>
                                                {{ $appointment->service_title }}
                                            </h4>

                                            <p>
                                                <i class="bi bi-calendar3"></i>
                                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y') }}

                                                <span class="mx-2">•</span>

                                                <i class="bi bi-clock"></i>
                                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                            </p>
                                        </div>

                                        <span class="status-badge {{ $statusClasses[$appointment->status] ?? '' }}">
                                        {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                                    </span>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="empty-mini-block">
                                <i class="bi bi-inbox"></i>

                                <div>
                                    <h4>
                                        История пока пустая
                                    </h4>

                                    <p>
                                        После записи на обслуживание она появится здесь.
                                    </p>
                                </div>
                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>
    </section>

@endsection
