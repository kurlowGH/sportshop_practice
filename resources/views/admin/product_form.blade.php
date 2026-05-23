@extends('layouts.app')

@section('title', isset($product) ? 'Редактирование товара' : 'Новый товар')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">{{ isset($product) ? 'Редактирование товара' : 'Новый товар' }}</h1>
    <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary">Назад</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Название</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug ?? '') }}" required>
                    <small class="text-muted">Уникальный идентификатор для URL</small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Цена</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" step="1" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Старая цена (опционально)</label>
                    <input type="number" name="old_price" class="form-control" value="{{ old('old_price', $product->old_price ?? '') }}" step="1">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Остаток на складе</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Категория</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Выберите категорию</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (isset($product) && $product->category_id == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Бренд</label>
                    <select name="brand_id" class="form-select" required>
                        <option value="">Выберите бренд</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ (isset($product) && $product->brand_id == $brand->id) ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Размеры</label>
                <div class="d-flex gap-3 flex-wrap">
                    @foreach($sizes as $size)
                        <div class="form-check">
                            <input type="checkbox" name="sizes[]" value="{{ $size->id }}" class="form-check-input" id="size_{{ $size->id }}"
                                {{ isset($product) && $product->sizes->contains($size->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="size_{{ $size->id }}">{{ $size->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Изображение товара</label>
                @if(isset($product) && $product->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $product->image) }}" style="height: 100px; border-radius: 8px;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Поддерживаются JPG, PNG (до 2 МБ)</small>
            </div>

            <div class="d-flex justify-content-between pt-3">
                <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary">Отмена</a>
                <button type="submit" class="btn btn-primary px-4">Сохранить</button>
            </div>
        </form>
    </div>
</div>

@endsection