@extends('layouts.app')

@section('title', 'История записей - ' . ($settings['site_title'] ?? 'Автосервис'))
@section('meta_description', 'Ваши записи на обслуживание и их статусы.')

@section('content')
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="section-badge"><i class="bi bi-clock-history"></i> Личный кабинет</div>
            <h1>Мои записи</h1>
            <p>История и статус ваших обращений в сервис</p>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($appointments->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered align-middle bg-white">
                    <thead class="table-light">
                        <tr>
                            <th>Услуга</th>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Статус</th>
                            <th>Стоимость</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointments as $appointment)
                            <tr>
                                <td class="fw-semibold">{{ $appointment->service_title }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</td>
                                <td>
                                    @php
                                        $statusClass = match($appointment->status) {
                                            'pending' => 'bg-warning text-dark',
                                            'confirmed' => 'bg-info text-dark',
                                            'completed' => 'bg-success text-white',
                                            'cancelled' => 'bg-secondary text-white',
                                            default => 'bg-light'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }} px-3 py-2">{{ $statuses[$appointment->status] ?? $appointment->status }}</span>
                                </td>
                                <td>{{ number_format($appointment->price, 0, ',', ' ') }} ₽</td>
                                <td>
                                    @if(in_array($appointment->status, ['pending', 'confirmed']))
                                        <form method="POST" action="{{ route('appointments.cancel', $appointment->id) }}" onsubmit="return confirm('Отменить запись?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Отменить</button>
                                        </form>
                                    @else
                                        <span class="text-secondary small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $appointments->links() }}
            </div>
        @else
            <div class="empty-block text-center py-5 bg-white rounded-2 border">
                <i class="bi bi-calendar-x fs-1 text-secondary"></i>
                <h5 class="mt-2">У вас пока нет записей</h5>
                <p class="small text-secondary mb-3">Запишитесь на обслуживание прямо сейчас</p>
                <a href="{{ route('appointments.create') }}" class="btn btn-danger">Создать запись</a>
            </div>
        @endif

        <div class="mt-4 text-center">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">На главную</a>
        </div>
    </div>
</section>
@endsection