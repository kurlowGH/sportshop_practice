@extends('layouts.app')

@section('title', 'Управление статьями')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-bold">Статьи</h1>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary rounded-pill px-4">+ Добавить статью</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-4 shadow-sm overflow-hidden">
    <table class="table table-hover mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-4">ID</th>
                <th>Заголовок</th>
                <th>Slug</th>
                <th>Просмотры</th>
                <th>Дата</th>
                <th class="text-end pe-4">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($articles as $article)
                <tr>
                    <td class="ps-4">{{ $article->id }}</a></td>
                    <td>{{ $article->title }}</a></td>
                    <td>{{ $article->slug }}</a></td>
                    <td>{{ $article->views }}</a></td>
                    <td>{{ $article->created_at->format('d.m.Y') }}</a></td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Изменить</a>
                        <form method="POST" action="{{ route('admin.articles.delete', $article->id) }}" style="display:inline;" onsubmit="return confirm('Удалить статью?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Удалить</button>
                        </form>
                    </a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection