@extends('layouts.app')

@section('title', 'Контакты - ' . ($settings['site_title'] ?? 'Автосервис'))
@section('meta_description', 'Контактная информация, адрес, телефон, режим работы.')

@section('content')
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="section-badge"><i class="bi bi-pin-map"></i> Контакты</div>
            <h1>Контактная информация</h1>
            <p>Свяжитесь с нами или посетите сервис лично</p>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="border rounded-2 p-4 bg-white h-100">
                    <h2 class="fs-5 fw-semibold mb-3">Как нас найти</h2>
                    <div class="mb-3">
                        <div class="fw-semibold">Телефон</div>
                        <a href="tel:{{ $settings['phone'] ?? '+7 (950) 173-40-18' }}" class="text-danger text-decoration-none">{{ $settings['phone'] ?? '+7 (950) 173-40-18' }}</a>
                    </div>
                    <div class="mb-3">
                        <div class="fw-semibold">Email</div>
                        <a href="mailto:{{ $settings['email'] ?? 'info@autoservice.ru' }}" class="text-danger">{{ $settings['email'] ?? 'info@autoservice.ru' }}</a>
                    </div>
                    <div class="mb-3">
                        <div class="fw-semibold">Адрес</div>
                        <div>{{ $settings['address'] ?? 'г. Ижевск, ул. Пушкинская, 268' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="fw-semibold">Режим работы</div>
                        <div>{{ $settings['working_hours'] ?? 'Пн-Пт: 09:00–20:00, Сб: 10:00–18:00, Вс: выходной' }}</div>
                    </div>
                    <hr>
                    <div class="small text-secondary">
                        Для записи используйте <a href="{{ route('appointments.create') }}" class="text-danger">онлайн-форму</a>.
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="border rounded-2 overflow-hidden bg-white">
                    <div id="map" style="height: 380px; width: 100%;"></div>
                    <div class="p-2 small text-secondary bg-light text-center">Схема проезда</div>
                </div>
                <div class="mt-3 p-3 bg-light rounded-2 small">
                    <strong>Как добраться:</strong> автобусы №12, 34, 56 до остановки «Автоцентр». Бесплатная парковка для клиентов.
                    <a href="https://yandex.ru/maps/?text={{ urlencode($settings['address'] ?? 'г. Ижевск, ул. Пушкинская, 268') }}" target="_blank" class="text-danger ms-2">Проложить маршрут →</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://api-maps.yandex.ru/2.1/?apikey=ваш_ключ_API&lang=ru_RU"></script>
<script>
    ymaps.ready(init);
    function init() {
        var lat = {{ $settings['map_lat'] ?? 56.8498 }};
        var lng = {{ $settings['map_lng'] ?? 53.2145 }};
        var map = new ymaps.Map("map", {
            center: [lat, lng],
            zoom: 16,
            controls: ["zoomControl", "fullscreenControl"]
        });
        var placemark = new ymaps.Placemark([lat, lng], {
            hintContent: "{{ $settings['site_title'] ?? 'Автосервис' }}",
            balloonContent: "{{ $settings['address'] ?? 'г. Ижевск, ул. Пушкинская, 268' }}"
        }, { preset: "islands#redIcon" });
        map.geoObjects.add(placemark);
    }
</script>
@endpush