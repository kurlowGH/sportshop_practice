@extends('layouts.app')

@section('title', isset($category) ? 'Редактирование категории' : 'Новая категория')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">{{ isset($category) ? 'Редактирование категории' : 'Новая категория' }}</h1>
    <a href="{{ route('admin.categories') }}" class="btn btn-outline-secondary">Назад</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}">
            @csrf
            @if(isset($category)) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Название категории</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug ?? '') }}" required>
                <small class="text-muted">Уникальный идентификатор для URL</small>
            </div>

            <div class="d-flex justify-content-between pt-3">
                <a href="{{ route('admin.categories') }}" class="btn btn-outline-secondary">Отмена</a>
                <button type="submit" class="btn btn-primary px-4">Сохранить</button>
            </div>
        </form>
    </div>
</div>

@endsection