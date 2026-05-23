@extends('layouts.app')

@section('title', 'Акции')
@section('content')

<h1 class="fs-2 fw-bold mb-4">Акции и скидки</h1>

<!-- Активные акции -->
@if($promotions->count() > 0)
    <h2 class="fs-3 fw-semibold mb-3">Текущие акции</h2>
    <div class="row mb-5">
        @foreach($promotions as $promotion)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="bg-white rounded-4 p-4 shadow-sm h-100">
                    @if($promotion->image)
                        <img src="{{ asset('storage/' . $promotion->image) }}" class="img-fluid rounded-4 mb-3" style="height: 160px; width: 100%; object-fit: cover;">
                    @else
                        <div class="bg-light rounded-4 mb-3" style="height: 160px;"></div>
                    @endif
                    <h5 class="fw-bold mb-2">{{ $promotion->title }}</h5>
                    @if($promotion->discount_percent)
                        <p class="text-danger fw-bold">Скидка {{ $promotion->discount_percent }}% на всё</p>
                    @endif
                    <p class="small text-muted mb-3">{{ $promotion->description ?: 'Специальное предложение' }}</p>
                    <p class="small text-muted">До {{ date('d.m.Y', strtotime($promotion->valid_to)) }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endif

<!-- Товары со скидкой -->
<h2 class="fs-3 fw-semibold mb-3">Товары со скидкой</h2>
@if($discountProducts->count() > 0)
    <div class="row">
        @foreach($discountProducts as $product)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="bg-white rounded-4 p-4 shadow-sm h-100">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded-4 mb-3" style="height: 180px; width: 100%; object-fit: cover;">
                    @else
                        <div class="bg-light rounded-4 mb-3" style="height: 180px;"></div>
                    @endif
                    <h5 class="fw-bold mb-2">{{ $product->name }}</h5>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="price-old">{{ number_format($product->old_price) }} ₽</span>
                        <span class="price-current fs-5">{{ number_format($product->price) }} ₽</span>
                        <span class="badge-discount">-{{ round((1 - $product->price / $product->old_price) * 100) }}%</span>
                    </div>
                    <a href="{{ route('catalog.show', $product->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill w-100">Подробнее</a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-4 p-5 text-center">
        <p class="text-muted mb-0">Товаров со скидкой пока нет</p>
    </div>
@endif

@endsection