@extends('layouts.app')

@section('title', 'О нас')
@section('content')

<div class="row justify-content-center mb-5">
    <div class="col-lg-8 text-center">
        <h1 class="display-4 fw-bold mb-3">О нас</h1>
        <p class="lead text-muted">Качественная спортивная одежда для активной жизни</p>
    </div>
</div>

<div class="row align-items-center mb-5">
    <div class="col-md-6 mb-4">
        <div class="bg-light rounded-4 p-5 text-center">
            <span class="display-1 text-primary fw-bold">SPORTLINE</span>
        </div>
    </div>
    <div class="col-md-6">
        <h3 class="fw-bold mb-3">Наша миссия</h3>
        <p class="text-muted mb-4">Сделать спорт доступным и комфортным для каждого. Мы предлагаем только качественную одежду и обувь от проверенных брендов.</p>
        
        <div class="mb-3">
            <h6 class="fw-bold mb-1">Гарантия качества</h6>
            <p class="small text-muted mb-0">Только оригинальные товары</p>
        </div>
        <div class="mb-3">
            <h6 class="fw-bold mb-1">Быстрая доставка</h6>
            <p class="small text-muted mb-0">По всей России за 3-5 дней</p>
        </div>
        <div class="mb-3">
            <h6 class="fw-bold mb-1">Поддержка 24/7</h6>
            <p class="small text-muted mb-0">Поможем с выбором</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-4 p-5 text-center">
    <div class="row">
        <div class="col-md-4">
            <div class="display-5 fw-bold text-primary">5000+</div>
            <p class="text-muted mb-0">Довольных клиентов</p>
        </div>
        <div class="col-md-4">
            <div class="display-5 fw-bold text-primary">50+</div>
            <p class="text-muted mb-0">Брендов</p>
        </div>
        <div class="col-md-4">
            <div class="display-5 fw-bold text-primary">10000+</div>
            <p class="text-muted mb-0">Проданных товаров</p>
        </div>
    </div>
</div>

@endsection