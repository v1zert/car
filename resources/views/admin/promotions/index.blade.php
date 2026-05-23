@extends('admin.layout')

@section('title', 'Управление акциями')

@section('page_title', 'Акции и предложения')

@section('content')

    @if(session('success'))
        <div class="alert alert-success admin-alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-stats-grid admin-stats-grid-5">

        <a href="{{ route('admin.promotions.index') }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['all'] }}</span>
                <p>Все акции</p>
            </div>
            <i class="bi bi-percent"></i>
        </a>

        <a href="{{ route('admin.promotions.index', ['status' => 'current']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['current'] }}</span>
                <p>Актуальные</p>
            </div>
            <i class="bi bi-fire"></i>
        </a>

        <a href="{{ route('admin.promotions.index', ['status' => 'active']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['active'] }}</span>
                <p>Активные</p>
            </div>
            <i class="bi bi-check-circle-fill"></i>
        </a>

        <a href="{{ route('admin.promotions.index', ['status' => 'inactive']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['inactive'] }}</span>
                <p>Отключённые</p>
            </div>
            <i class="bi bi-pause-circle-fill"></i>
        </a>

        <a href="{{ route('admin.promotions.index', ['status' => 'expired']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['expired'] }}</span>
                <p>Завершённые</p>
            </div>
            <i class="bi bi-calendar-x"></i>
        </a>

    </div>

    <div class="admin-card mt-4">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-funnel"></i>
                Фильтр акций
            </h2>
        </div>

        <form method="GET" action="{{ route('admin.promotions.index') }}" class="admin-filter-form">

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
                           placeholder="Название или описание акции">
                </div>

                <div class="col-lg-3">
                    <label for="status" class="form-label">
                        Статус
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">Все акции</option>

                        <option value="current" {{ $status === 'current' ? 'selected' : '' }}>
                            Актуальные
                        </option>

                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>
                            Активные
                        </option>

                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>
                            Отключённые
                        </option>

                        <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>
                            Завершённые
                        </option>
                    </select>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-search me-1"></i>
                            Найти
                        </button>

                        <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary">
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
                <i class="bi bi-percent"></i>
                Список акций
            </h2>

            <a href="{{ route('admin.promotions.create') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Добавить акцию
            </a>
        </div>

        @if($promotions->count() > 0)

            <div class="table-responsive">
                <table class="table admin-table align-middle">

                    <thead>
                    <tr>
                        <th>Фото</th>
                        <th>Акция</th>
                        <th>Срок действия</th>
                        <th>Создал</th>
                        <th>Статус</th>
                        <th class="text-end">Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($promotions as $promotion)

                        @php
                            $isExpired = $promotion->end_date && $promotion->end_date < now()->toDateString();

                            $isCurrent = $promotion->is_active
                                && $promotion->start_date <= now()->toDateString()
                                && (!$promotion->end_date || $promotion->end_date >= now()->toDateString());
                        @endphp

                        <tr>
                            <td>
                                <div class="admin-promotion-image">
                                    @if($promotion->image)
                                        <img src="{{ asset('public/img/' . $promotion->image) }}" alt="{{ $promotion->title }}">
                                    @else
                                        <div class="admin-promotion-placeholder">
                                            <i class="bi bi-percent"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <strong>
                                    {{ $promotion->title }}
                                </strong>

                                <div class="admin-muted">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($promotion->description), 90) }}
                                </div>
                            </td>

                            <td>
                                <div>
                                    <i class="bi bi-calendar3 text-danger me-1"></i>
                                    с {{ \Carbon\Carbon::parse($promotion->start_date)->format('d.m.Y') }}
                                </div>

                                <div class="admin-muted">
                                    @if($promotion->end_date)
                                        до {{ \Carbon\Carbon::parse($promotion->end_date)->format('d.m.Y') }}
                                    @else
                                        без срока окончания
                                    @endif
                                </div>
                            </td>

                            <td>
                                {{ $promotion->creator_name ?? 'Не указан' }}
                            </td>

                            <td>
                                @if(!$promotion->is_active)
                                    <span class="admin-small-badge warning">
                                        Отключена
                                    </span>
                                @elseif($isExpired)
                                    <span class="admin-small-badge danger">
                                        Завершена
                                    </span>
                                @elseif($isCurrent)
                                    <span class="admin-small-badge success">
                                        Актуальна
                                    </span>
                                @else
                                    <span class="admin-small-badge info">
                                        Запланирована
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">

                                <div class="admin-actions-inline">

                                    <a href="{{ route('admin.promotions.edit', $promotion->id) }}"
                                       class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.promotions.toggle', $promotion->id) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-outline-warning btn-sm">
                                            @if($promotion->is_active)
                                                <i class="bi bi-pause-fill"></i>
                                            @else
                                                <i class="bi bi-play-fill"></i>
                                            @endif
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.promotions.destroy', $promotion->id) }}"
                                          onsubmit="return confirm('Вы уверены, что хотите удалить акцию?')">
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
                {{ $promotions->links() }}
            </div>

        @else

            <div class="admin-empty">
                <i class="bi bi-percent"></i>
                <p>Акции не найдены.</p>
            </div>

        @endif

    </div>

@endsection
