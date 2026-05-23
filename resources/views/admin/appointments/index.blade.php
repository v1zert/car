@extends('admin.layout')

@section('title', 'Управление записями')

@section('page_title', 'Записи клиентов')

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

    @if(session('success'))
        <div class="alert alert-success admin-alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger admin-alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            Проверьте правильность заполнения формы.
        </div>
    @endif

    <div class="admin-stats-grid admin-stats-grid-5">

        <a href="{{ route('admin.appointments.index') }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['all'] }}</span>
                <p>Все записи</p>
            </div>
            <i class="bi bi-list-check"></i>
        </a>

        <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['pending'] }}</span>
                <p>Ожидают</p>
            </div>
            <i class="bi bi-hourglass-split"></i>
        </a>

        <a href="{{ route('admin.appointments.index', ['status' => 'confirmed']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['confirmed'] }}</span>
                <p>Подтверждены</p>
            </div>
            <i class="bi bi-check-circle-fill"></i>
        </a>

        <a href="{{ route('admin.appointments.index', ['status' => 'completed']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['completed'] }}</span>
                <p>Выполнены</p>
            </div>
            <i class="bi bi-tools"></i>
        </a>

        <a href="{{ route('admin.appointments.index', ['status' => 'cancelled']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['cancelled'] }}</span>
                <p>Отменены</p>
            </div>
            <i class="bi bi-x-circle-fill"></i>
        </a>

    </div>

    <div class="admin-card mt-4">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-funnel"></i>
                Фильтр записей
            </h2>
        </div>

        <form method="GET" action="{{ route('admin.appointments.index') }}" class="admin-filter-form">

            <div class="row g-3 align-items-end">

                <div class="col-lg-5">
                    <label for="search" class="form-label">
                        Поиск
                    </label>

                    <input type="text"
                           id="search"
                           name="search"
                           class="form-control"
                           value="{{ $search }}"
                           placeholder="Имя, email, телефон или услуга">
                </div>

                <div class="col-lg-4">
                    <label for="status" class="form-label">
                        Статус
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">Все статусы</option>

                        <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                            Ожидает
                        </option>

                        <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>
                            Подтверждена
                        </option>

                        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>
                            Выполнена
                        </option>

                        <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>
                            Отменена
                        </option>
                    </select>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-search me-1"></i>
                            Найти
                        </button>

                        <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">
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
                <i class="bi bi-calendar-check"></i>
                Список записей
            </h2>

            <a href="{{ route('appointments.create') }}" target="_blank" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Создать запись
            </a>
        </div>

        @if($appointments->count() > 0)

            <div class="table-responsive">
                <table class="table admin-table align-middle">

                    <thead>
                    <tr>
                        <th>Клиент</th>
                        <th>Услуга</th>
                        <th>Дата и время</th>
                        <th>Стоимость</th>
                        <th>Примечание</th>
                        <th>Статус</th>
                        <th class="text-end">Изменить</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($appointments as $appointment)

                        <tr>
                            <td>
                                <strong>
                                    {{ $appointment->user_name }}
                                </strong>

                                <div class="admin-muted">
                                    {{ $appointment->user_email }}
                                </div>

                                @if($appointment->user_phone)
                                    <div class="admin-muted">
                                        {{ $appointment->user_phone }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <strong>
                                    {{ $appointment->service_title }}
                                </strong>
                            </td>

                            <td>
                                <div>
                                    <i class="bi bi-calendar3 text-danger me-1"></i>
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y') }}
                                </div>

                                <div class="admin-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                </div>
                            </td>

                            <td>
                                {{ number_format($appointment->service_price, 0, '.', ' ') }} ₽
                            </td>

                            <td>
                                @if($appointment->notes)
                                    <span class="admin-note">
                                        {{ \Illuminate\Support\Str::limit($appointment->notes, 70) }}
                                    </span>
                                @else
                                    <span class="text-muted">
                                        —
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClasses[$appointment->status] ?? '' }}">
                                    {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                                </span>
                            </td>

                            <td class="text-end">

                                <form method="POST"
                                      action="{{ route('admin.appointments.updateStatus', $appointment->id) }}"
                                      class="admin-status-form">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="form-select form-select-sm">
                                        <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>
                                            Ожидает
                                        </option>

                                        <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>
                                            Подтвердить
                                        </option>

                                        <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>
                                            Выполнена
                                        </option>

                                        <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>
                                            Отменена
                                        </option>
                                    </select>

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Сохранить
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @endforeach
                    </tbody>

                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $appointments->links() }}
            </div>

        @else

            <div class="admin-empty">
                <i class="bi bi-calendar-x"></i>
                <p>Записей не найдено.</p>
            </div>

        @endif

    </div>

@endsection
