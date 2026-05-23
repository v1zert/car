@extends('admin.layout')

@section('title', 'Управление услугами')

@section('page_title', 'Услуги автосервиса')

@section('content')

    @if(session('success'))
        <div class="alert alert-success admin-alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger admin-alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="admin-stats-grid admin-stats-grid-4">

        <a href="{{ route('admin.services.index') }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['all'] }}</span>
                <p>Все услуги</p>
            </div>
            <i class="bi bi-tools"></i>
        </a>

        <a href="{{ route('admin.services.index', ['status' => 'active']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['active'] }}</span>
                <p>Активные</p>
            </div>
            <i class="bi bi-check-circle-fill"></i>
        </a>

        <a href="{{ route('admin.services.index', ['status' => 'inactive']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['inactive'] }}</span>
                <p>Отключённые</p>
            </div>
            <i class="bi bi-pause-circle-fill"></i>
        </a>

        <div class="admin-stat-card">
            <div>
                <span>{{ $stats['appointments'] }}</span>
                <p>Записей всего</p>
            </div>
            <i class="bi bi-calendar-check"></i>
        </div>

    </div>

    <div class="admin-card mt-4">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-funnel"></i>
                Фильтр услуг
            </h2>
        </div>

        <form method="GET" action="{{ route('admin.services.index') }}" class="admin-filter-form">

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
                           placeholder="Название, описание или URL">
                </div>

                <div class="col-lg-3">
                    <label for="status" class="form-label">
                        Статус
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">Все услуги</option>

                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>
                            Активные
                        </option>

                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>
                            Отключённые
                        </option>
                    </select>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-search me-1"></i>
                            Найти
                        </button>

                        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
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
                <i class="bi bi-wrench-adjustable"></i>
                Список услуг
            </h2>

            <a href="{{ route('admin.services.create') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Добавить услугу
            </a>
        </div>

        @if($services->count() > 0)

            <div class="table-responsive">
                <table class="table admin-table align-middle">

                    <thead>
                    <tr>
                        <th>Фото</th>
                        <th>Название</th>
                        <th>URL</th>
                        <th>Цена</th>
                        <th>Статус</th>
                        <th class="text-end">Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($services as $service)

                        <tr>
                            <td>
                                <div class="admin-service-image">
                                    @if($service->image)
                                        <img src="{{ asset('public/img/' . $service->image) }}" alt="{{ $service->title }}">
                                    @else
                                        <div class="admin-service-placeholder">
                                            <i class="bi bi-tools"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <strong>
                                    {{ $service->title }}
                                </strong>

                                <div class="admin-muted">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 80) }}
                                </div>
                            </td>

                            <td>
                                <code>
                                    {{ $service->slug }}
                                </code>
                            </td>

                            <td>
                                <strong>
                                    {{ number_format($service->price, 0, '.', ' ') }} ₽
                                </strong>
                            </td>

                            <td>
                                @if($service->is_active)
                                    <span class="admin-small-badge success">
                                        Активна
                                    </span>
                                @else
                                    <span class="admin-small-badge warning">
                                        Отключена
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">

                                <div class="admin-actions-inline">

                                    <a href="{{ route('services.show', $service->slug) }}"
                                       target="_blank"
                                       class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.services.edit', $service->id) }}"
                                       class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.services.toggle', $service->id) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-outline-warning btn-sm">
                                            @if($service->is_active)
                                                <i class="bi bi-pause-fill"></i>
                                            @else
                                                <i class="bi bi-play-fill"></i>
                                            @endif
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.services.destroy', $service->id) }}"
                                          onsubmit="return confirm('Вы уверены, что хотите удалить услугу?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>

                            </td>
                        </tr>

                    @endforeach
                    </tbody>

                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $services->links() }}
            </div>

        @else

            <div class="admin-empty">
                <i class="bi bi-tools"></i>
                <p>Услуги не найдены.</p>
            </div>

        @endif

    </div>

@endsection
