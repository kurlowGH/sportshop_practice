@extends('layouts.app')

@section('title', 'Каталог')
@section('content')

<div class="row">
    <div class="col-lg-3 mb-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Фильтры</h5>
            <form method="GET" action="{{ route('catalog.index') }}">
                <h6 class="fw-semibold mb-2">Категории</h6>
                @foreach($categories as $cat)
                    @php
                        $categoryValue = request()->get('category');
                        $checked = false;
                        if (is_array($categoryValue)) {
                            $checked = in_array($cat->slug, $categoryValue);
                        } elseif (is_string($categoryValue)) {
                            $checked = ($cat->slug == $categoryValue);
                        }
                    @endphp
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="category[]" value="{{ $cat->slug }}" id="cat_{{ $cat->id }}" {{ $checked ? 'checked' : '' }}>
                        <label class="form-check-label small" for="cat_{{ $cat->id }}">{{ $cat->name }}</label>
                    </div>
                @endforeach

                <h6 class="fw-semibold mb-2 mt-3">Бренды</h6>
                @foreach($brands as $brand)
                    @php
                        $brandValue = request()->get('brand');
                        $checked = false;
                        if (is_array($brandValue)) {
                            $checked = in_array($brand->slug, $brandValue);
                        } elseif (is_string($brandValue)) {
                            $checked = ($brand->slug == $brandValue);
                        }
                    @endphp
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="brand[]" value="{{ $brand->slug }}" id="brand_{{ $brand->id }}" {{ $checked ? 'checked' : '' }}>
                        <label class="form-check-label small" for="brand_{{ $brand->id }}">{{ $brand->name }}</label>
                    </div>
                @endforeach

                <h6 class="fw-semibold mb-2 mt-3">Цена</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <input type="number" name="price_min" class="form-control form-control-sm" placeholder="от" value="{{ request('price_min') }}">
                    </div>
                    <div class="col-6">
                        <input type="number" name="price_max" class="form-control form-control-sm" placeholder="до" value="{{ request('price_max') }}">
                    </div>
                </div>

                <h6 class="fw-semibold mb-2 mt-3">Размеры</h6>
                @foreach($sizes as $size)
                    @php
                        $sizeValue = request()->get('size');
                        $checked = false;
                        if (is_array($sizeValue)) {
                            $checked = in_array($size->id, $sizeValue);
                        } elseif (is_string($sizeValue)) {
                            $checked = ($size->id == $sizeValue);
                        }
                    @endphp
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="size[]" value="{{ $size->id }}" id="size_{{ $size->id }}" {{ $checked ? 'checked' : '' }}>
                        <label class="form-check-label small" for="size_{{ $size->id }}">{{ $size->name }}</label>
                    </div>
                @endforeach

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill">Применить</button>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="row">
            @forelse($products as $product)
                <div class="col-md-6 col-lg-4 mb-4">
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
            @empty
                <div class="col-12">
                    <div class="bg-white rounded-4 p-5 text-center">
                        <p class="text-muted mb-0">Товары не найдены</p>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    </div>
</div>

@endsection