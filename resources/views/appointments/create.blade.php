@extends('layouts.app')

@section('title', 'Запись на сервис - ' . ($settings['site_title'] ?? 'Автосервис'))
@section('meta_description', 'Онлайн-запись на обслуживание. Выберите услугу, дату и время.')

@section('content')
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="section-badge"><i class="bi bi-calendar-check"></i> Онлайн-запись</div>
            <h1>Записаться на обслуживание</h1>
            <p>Заполните форму, и мы подтвердим запись в ближайшее время</p>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="border rounded-2 bg-white p-4 p-md-5">
                    <form method="POST" action="{{ route('appointments.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="service_id" class="form-label fw-semibold">Услуга <span class="text-danger">*</span></label>
                            <select name="service_id" id="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                                <option value="">-- Выберите услугу --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ (old('service_id', $selectedServiceId ?? '') == $service->id) ? 'selected' : '' }}>
                                        {{ $service->title }} — {{ number_format($service->price, 0, ',', ' ') }} ₽
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="appointment_date" class="form-label fw-semibold">Дата <span class="text-danger">*</span></label>
                                <input type="date" name="appointment_date" id="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" value="{{ old('appointment_date') }}" min="{{ date('Y-m-d') }}" required>
                                @error('appointment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="appointment_time" class="form-label fw-semibold">Время <span class="text-danger">*</span></label>
                                <input type="time" name="appointment_time" id="appointment_time" class="form-control @error('appointment_time') is-invalid @enderror" value="{{ old('appointment_time') }}" required>
                                @error('appointment_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Работаем с 09:00 до 20:00 (пн-пт), сб 10:00–18:00, вс – по записи</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-semibold">Комментарий</label>
                            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Например, особые пожелания или неисправности">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Назад</a>
                            <button type="submit" class="btn btn-danger px-4">Отправить запись</button>
                        </div>
                    </form>
                </div>

                <div class="mt-4 text-center small text-secondary">
                    <i class="bi bi-info-circle"></i> После отправки заявки наш администратор свяжется с вами для подтверждения.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection