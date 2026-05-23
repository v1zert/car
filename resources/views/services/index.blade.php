@extends('layouts.app')

@section('title', 'Услуги - ' . ($settings['site_title'] ?? 'Автосервис'))
@section('meta_description', 'Полный перечень услуг автосервиса: диагностика, ремонт, ТО, шиномонтаж, кузовной ремонт. Цены и описание.')

@section('content')
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="section-badge"><i class="bi bi-wrench"></i> Наши услуги</div>
            <h1>Ремонт и обслуживание автомобилей</h1>
            <p>Профессиональный подход, современное оборудование, гарантия на все работы</p>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        @if($services->count() > 0)
            <div class="row g-4">
                @foreach($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <div class="article-card h-100 d-flex flex-column">
                            <div class="article-image">
                                @if($service->image)
                                    <img src="{{ asset('public/img/' . $service->image) }}" alt="{{ $service->title }}">
                                @else
                                    <div class="article-image-placeholder">
                                        <i class="bi bi-tools"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="article-body flex-grow-1">
                                <h2>
                                    <a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a>
                                </h2>
                                <p class="small text-secondary mb-2">{{ \Illuminate\Support\Str::limit(strip_tags($service->description), 100) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="fw-bold text-danger fs-5">{{ number_format($service->price, 0, ',', ' ') }} ₽</span>
                                    <a href="{{ route('services.show', $service->slug) }}" class="article-link">Подробнее →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pagination-wrapper mt-5">
                {{ $services->links() }}
            </div>
        @else
            <div class="empty-block text-center py-5">
                <i class="bi bi-wrench fs-1 text-secondary"></i>
                <h5 class="mt-2">Список услуг обновляется</h5>
                <p class="small text-secondary">Скоро здесь появится полный перечень работ.</p>
            </div>
        @endif
    </div>
</section>

<div class="bg-light py-4 text-center border-top">
    <div class="container">
        <h5 class="fw-semibold mb-2">Нужна консультация?</h5>
        <a href="{{ route('contacts') }}" class="btn btn-outline-danger me-2">Связаться</a>
        <a href="{{ route('appointments.create') }}" class="btn btn-danger">Записаться онлайн</a>
    </div>
</div>
@endsection