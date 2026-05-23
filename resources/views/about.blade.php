@extends('layouts.app')

@section('title', 'О компании - ' . ($settings['site_title'] ?? 'Автосервис'))
@section('meta_description', 'Информация об автосервисе, опыт, квалификация, преимущества.')

@section('content')
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="section-badge"><i class="bi bi-building"></i> О компании</div>
            <h1>{{ $settings['site_title'] ?? 'АвтоСервис' }}</h1>
            <p>Профессиональный ремонт и обслуживание автомобилей</p>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-semibold mb-3">Основные сведения</h2>
                <p>Автосервис работает с 2014 года. Выполнено более 5000 заказов. Штат — 12 сертифицированных специалистов.</p>
                <p>Используется профессиональное оборудование, прямые поставки запчастей. Гарантия на работы — 6 месяцев.</p>
                <p>В 2023 году предприятие получило награду «Лучший автосервис года» в городском конкурсе.</p>
            </div>
            <div class="col-lg-6">
                <div class="rounded-2 overflow-hidden border">
                    <img src="public\img\автосервис.jpg" alt="Фото автосервиса" class="img-fluid w-100">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-5 border-top">
    <div class="container">
        <h2 class="text-center fw-semibold mb-4">Преимущества</h2>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <i class="bi bi-wrench fs-1 text-danger mb-2 d-block"></i>
                <h5 class="fw-semibold">Оснащение</h5>
                <p class="small text-secondary">Современное диагностическое и ремонтное оборудование.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-file-check fs-1 text-danger mb-2 d-block"></i>
                <h5 class="fw-semibold">Гарантия</h5>
                <p class="small text-secondary">Письменная гарантия на все виды работ — 6 месяцев.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-truck fs-1 text-danger mb-2 d-block"></i>
                <h5 class="fw-semibold">Логистика</h5>
                <p class="small text-secondary">Прямые поставки запчастей, экономия для клиента.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-semibold mb-4">Специалисты</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="border rounded-2 p-3 text-center h-100">
                    <img src="public\img\чувак номер 3.jpg" class="rounded-circle mb-2" width="100" height="100" style="object-fit: cover;">
                    <h6 class="fw-semibold mb-0">Иван Петров</h6>
                    <div class="small text-secondary">Главный инженер, стаж 12 лет</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded-2 p-3 text-center h-100">
                    <img src="public\img\чел номер 2.jpg" class="rounded-circle mb-2" width="100" height="100" style="object-fit: cover;">
                    <h6 class="fw-semibold mb-0">Сергей Ковалёв</h6>
                    <div class="small text-secondary">Маляр-кузовщик, стаж 8 лет</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded-2 p-3 text-center h-100">
                    <img src="public\img\иван.jpg" class="rounded-circle mb-2" width="100" height="100" style="object-fit: cover;">
                    <h6 class="fw-semibold mb-0">Анна Смирнова</h6>
                    <div class="small text-secondary">Администратор, консультирование клиентов</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="bg-light py-4 text-center border-top">
    <div class="container">
        <h5 class="fw-semibold mb-2">Запись на обслуживание</h5>
        <a href="{{ route('appointments.create') }}" class="btn btn-danger">Записаться онлайн</a>
    </div>
</div>
@endsection