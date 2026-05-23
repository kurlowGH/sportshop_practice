@extends('layouts.app')

@section('title', 'Главная')
@section('content')

<div class="row justify-content-center text-center py-5">
    <div class="col-lg-8">
        <h1 class="display-3 fw-bold mb-3">SPORTLINE</h1>
        <p class="lead text-muted mb-4">Качественная спортивная одежда и обувь для активной жизни</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg px-5">В каталог</a>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="text-center p-4 bg-white rounded-4 shadow-sm">
            <i class="fas fa-truck fa-2x text-primary mb-3"></i>
            <h5 class="fw-semibold">Бесплатная доставка</h5>
            <p class="small text-muted">от 5000 ₽</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center p-4 bg-white rounded-4 shadow-sm">
            <i class="fas fa-undo-alt fa-2x text-primary mb-3"></i>
            <h5 class="fw-semibold">Возврат 30 дней</h5>
            <p class="small text-muted">без проблем</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center p-4 bg-white rounded-4 shadow-sm">
            <i class="fas fa-shield-alt fa-2x text-primary mb-3"></i>
            <h5 class="fw-semibold">Гарантия качества</h5>
            <p class="small text-muted">оригиналы</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center p-4 bg-white rounded-4 shadow-sm">
            <i class="fas fa-headset fa-2x text-primary mb-3"></i>
            <h5 class="fw-semibold">Поддержка</h5>
            <p class="small text-muted">ежедневно</p>
        </div>
    </div>
</div>

@if($promotions->count() > 0)
<div class="mb-5">
    <h2 class="fs-2 fw-semibold mb-4">Акции</h2>
    <div class="row">
        @foreach($promotions as $promotion)
            <div class="col-md-4 mb-4">
                <div class="bg-white rounded-4 p-4 h-100 shadow-sm">
                    <h5 class="fw-bold mb-2">{{ $promotion->title }}</h5>
                    @if($promotion->discount_percent)
                        <p class="text-danger fw-bold">Скидка {{ $promotion->discount_percent }}%</p>
                    @endif
                    <p class="small text-muted">{{ $promotion->description ?: 'Специальное предложение' }}</p>
                    <a href="{{ route('promotions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Подробнее</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fs-2 fw-semibold">Популярное</h2>
        <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Все товары</a>
    </div>
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="product-card">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded-4 mb-3" style="height: 180px; width: 100%; object-fit: cover;">
                    @else
                        <div class="bg-light rounded-4 mb-3 d-flex align-items-center justify-content-center" style="height: 180px;">
                            <i class="fas fa-image fa-2x text-muted"></i>
                        </div>
                    @endif
                    <h6 class="fw-semibold mb-2">{{ $product->name }}</h6>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        @if($product->old_price && $product->old_price > $product->price)
                            <span class="price-old">{{ number_format($product->old_price) }} ₽</span>
                            <span class="price-current">{{ number_format($product->price) }} ₽</span>
                            <span class="badge-discount">-{{ round((1 - $product->price / $product->old_price) * 100) }}%</span>
                        @else
                            <span class="price-current">{{ number_format($product->price) }} ₽</span>
                        @endif
                    </div>
                    <a href="{{ route('catalog.show', $product->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill w-100">Подробнее</a>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection