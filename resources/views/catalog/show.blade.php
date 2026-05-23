@extends('layouts.app')

@section('title', $product->name)
@section('content')

<div class="row">
    <div class="col-md-6 mb-4">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded-4 shadow-sm w-100" alt="{{ $product->name }}">
        @else
            <div class="bg-light rounded-4 p-5 text-center">
                <i class="fas fa-image fa-4x text-muted"></i>
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <h1 class="fs-2 fw-bold mb-3">{{ $product->name }}</h1>
        
        <div class="mb-3">
            <span class="badge bg-secondary me-1">{{ $product->brand->name ?? '—' }}</span>
            <span class="badge bg-secondary me-1">{{ $product->category->name ?? '—' }}</span>
            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                {{ $product->stock > 0 ? 'В наличии' : 'Нет в наличии' }}
            </span>
        </div>
        
        <div class="mb-4">
            @if($product->old_price && $product->old_price > $product->price)
                <span class="price-old fs-5">{{ number_format($product->old_price) }} ₽</span>
                <span class="fs-2 fw-bold text-primary ms-2">{{ number_format($product->price) }} ₽</span>
                <span class="badge-discount ms-2">-{{ round((1 - $product->price / $product->old_price) * 100) }}%</span>
            @else
                <span class="fs-2 fw-bold text-primary">{{ number_format($product->price) }} ₽</span>
            @endif
        </div>
        
        <p class="text-muted mb-4">{{ $product->description }}</p>
        
        <h6 class="fw-semibold mb-2">Размеры</h6>
        <div class="mb-3">
            @foreach($product->sizes as $size)
                <span class="badge bg-light text-dark border me-1 py-2 px-3">{{ $size->name }}</span>
            @endforeach
        </div>

        <form method="POST" action="{{ route('cart.add', $product) }}">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Выберите размер</label>
                <select name="size_id" class="form-select w-auto">
                    <option value="">Без размера</option>
                    @foreach($product->sizes as $size)
                        <option value="{{ $size->id }}">{{ $size->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2">
                <i class="fas fa-shopping-cart me-2"></i>В корзину
            </button>
        </form>
    </div>
</div>

<hr class="my-5">

<h3 class="fs-3 fw-bold mb-4">Отзывы</h3>

@php
    $approvedReviews = $product->reviews->where('status', 'approved');
@endphp

@forelse($approvedReviews as $review)
    <div class="bg-white rounded-4 p-4 mb-3 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <strong>{{ $review->user->name }}</strong>
            <span class="badge bg-light text-dark">Оценка: {{ $review->rating }}/5</span>
        </div>
        <p class="mb-2">{{ $review->comment }}</p>
        <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
    </div>
@empty
    <p class="text-muted">Пока нет отзывов. Будьте первым!</p>
@endforelse

@auth
    <div class="bg-white rounded-4 p-4 mt-4">
        <h5 class="fw-bold mb-3">Оставить отзыв</h5>
        <form method="POST" action="{{ route('reviews.store', $product) }}">
            @csrf
            <div class="mb-3">
                <select name="rating" class="form-select w-auto" required>
                    <option value="">Оценка</option>
                    <option value="5">5 - Отлично</option>
                    <option value="4">4 - Хорошо</option>
                    <option value="3">3 - Средне</option>
                    <option value="2">2 - Плохо</option>
                    <option value="1">1 - Ужасно</option>
                </select>
            </div>
            <div class="mb-3">
                <textarea name="comment" class="form-control" rows="4" placeholder="Ваш отзыв" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary rounded-pill px-4">Отправить</button>
        </form>
    </div>
@else
    <div class="bg-light rounded-4 p-4 text-center mt-4">
        <p class="mb-0">Чтобы оставить отзыв, <a href="{{ route('login') }}">войдите</a> или <a href="{{ route('register') }}">зарегистрируйтесь</a>.</p>
    </div>
@endauth

@endsection