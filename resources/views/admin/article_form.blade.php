@extends('layouts.app')

@section('title', isset($article) ? 'Редактирование статьи' : 'Новая статья')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-bold">{{ isset($article) ? 'Редактирование статьи' : 'Новая статья' }}</h1>
    <a href="{{ route('admin.articles') }}" class="btn btn-outline-secondary rounded-pill px-4">Назад</a>
</div>

<div class="bg-white rounded-4 p-4 p-md-5 shadow-sm">
    <form method="POST" action="{{ isset($article) ? route('admin.articles.update', $article->id) : route('admin.articles.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($article)) @method('PUT') @endif

        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label fw-semibold">Заголовок</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $article->title ?? '') }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug', $article->slug ?? '') }}" required>
                <small class="text-muted">Уникальный идентификатор для URL</small>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Краткое описание</label>
            <textarea name="short_description" class="form-control" rows="2">{{ old('short_description', $article->short_description ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Изображение</label>
            @if(isset($article) && $article->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $article->image) }}" style="height: 80px; border-radius: 8px;">
                </div>
            @endif
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Полный текст</label>
            <textarea name="content" class="form-control" rows="12" required>{{ old('content', $article->content ?? '') }}</textarea>
        </div>

        <div class="d-flex justify-content-between pt-3">
            <a href="{{ route('admin.articles') }}" class="btn btn-outline-secondary rounded-pill px-4">Отмена</a>
            <button type="submit" class="btn btn-primary rounded-pill px-5">Сохранить</button>
        </div>
    </form>
</div>

@endsection