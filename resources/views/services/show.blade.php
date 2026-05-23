@extends('layouts.app')

@section('title', $service->title . ' - ' . ($settings['site_title'] ?? 'Автосервис'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($service->description), 160))

@section('content')
<section class="article-detail-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="article-detail-card">
                    <div class="article-detail-header">
                        <a href="{{ route('services.index') }}" class="back-link">← Все услуги</a>
                        <h1>{{ $service->title }}</h1>
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="article-detail-meta">
                                <span><i class="bi bi-tag"></i> Стоимость: </span>
                                <span class="fw-bold text-danger fs-4">{{ number_format($service->price, 0, ',', ' ') }} ₽</span>
                            </div>
                        </div>
                    </div>

                    @if($service->image)
                        <div class="article-detail-image">
                            <img src="{{ asset('public/img/' . $service->image) }}" alt="{{ $service->title }}">
                        </div>
                    @endif

                    <div class="article-detail-content">
                        {!! nl2br(e($service->description)) !!}
                    </div>

                    <div class="article-detail-footer">
                        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">К списку услуг</a>
                        <a href="{{ route('appointments.create') }}?service={{ $service->slug }}" class="btn btn-danger">Записаться на эту услугу</a>
                    </div>
                </div>

                @if(isset($similarServices) && $similarServices->count() > 0)
                    <div class="mt-5">
                        <h3 class="fw-semibold mb-4">Другие услуги</h3>
                        <div class="row g-4">
                            @foreach($similarServices as $similar)
                                <div class="col-md-4">
                                    <div class="border rounded-2 p-3 h-100">
                                        <h6 class="fw-bold">
                                            <a href="{{ route('services.show', $similar->slug) }}" class="text-decoration-none">{{ $similar->title }}</a>
                                        </h6>
                                        <p class="small text-secondary">{{ \Illuminate\Support\Str::limit(strip_tags($similar->description), 70) }}</p>
                                        <div class="text-danger fw-bold">{{ number_format($similar->price, 0, ',', ' ') }} ₽</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection