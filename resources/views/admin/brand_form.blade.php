@extends('layouts.app')

@section('title', isset($brand) ? 'Редактирование бренда' : 'Новый бренд')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">{{ isset($brand) ? 'Редактирование бренда' : 'Новый бренд' }}</h1>
    <a href="{{ route('admin.brands') }}" class="btn btn-outline-secondary">Назад</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ isset($brand) ? route('admin.brands.update', $brand->id) : route('admin.brands.store') }}">
            @csrf
            @if(isset($brand)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Название бренда</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $brand->name ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug', $brand->slug ?? '') }}" required>
                <small class="text-muted">Уникальный идентификатор для URL</small>
            </div>

            <div class="d-flex justify-content-between pt-3">
                <a href="{{ route('admin.brands') }}" class="btn btn-outline-secondary">Отмена</a>
                <button type="submit" class="btn btn-primary px-4">Сохранить</button>
            </div>
        </form>
    </div>
</div>

@endsection