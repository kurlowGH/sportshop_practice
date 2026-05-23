@extends('layouts.app')

@section('title', 'Управление категориями')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-bold">Категории</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Добавить категорию</h5>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Название</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Slug</label>
                    <input type="text" name="slug" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Добавить</button>
            </form>
        </div>
    </div>
    <div class="col-md-7">
        <div class="bg-white rounded-4 shadow-sm overflow-hidden">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Название</th>
                        <th>Slug</th>
                        <th class="text-end pe-4">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td class="ps-4">{{ $category->id }}</a></td>
                            <td>{{ $category->name }}</a></td>
                            <td>{{ $category->slug }}</a></td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Изменить</a>
                                <form method="POST" action="{{ route('admin.categories.delete', $category->id) }}" style="display:inline;" onsubmit="return confirm('Удалить категорию?')">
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
    </div>
</div>

@endsection