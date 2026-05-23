@extends('layouts.app')

@section('title', isset($promotion) ? 'Редактирование акции' : 'Новая акция')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">{{ isset($promotion) ? 'Редактирование акции' : 'Новая акция' }}</h1>
    <a href="{{ route('admin.promotions') }}" class="btn btn-outline-secondary">Назад</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ isset($promotion) ? route('admin.promotions.update', $promotion->id) : route('admin.promotions.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($promotion)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Название акции</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $promotion->title ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Изображение акции</label>
                @if(isset($promotion) && $promotion->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $promotion->image) }}" style="height: 100px; border-radius: 8px;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Поддерживаются JPG, PNG (до 2 МБ)</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $promotion->description ?? '') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Скидка (%)</label>
                    <input type="number" name="discount_percent" class="form-control" value="{{ old('discount_percent', $promotion->discount_percent ?? '') }}" min="1" max="100">
                    <small class="text-muted">Необязательно</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Дата начала</label>
                    <input type="date" name="valid_from" class="form-control" value="{{ old('valid_from', $promotion->valid_from ?? '') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Дата окончания</label>
                    <input type="date" name="valid_to" class="form-control" value="{{ old('valid_to', $promotion->valid_to ?? '') }}" required>
                </div>
            </div>

            <div class="d-flex justify-content-between pt-3">
                <a href="{{ route('admin.promotions') }}" class="btn btn-outline-secondary">Отмена</a>
                <button type="submit" class="btn btn-primary px-4">Сохранить</button>
            </div>
        </form>
    </div>
</div>

@endsection