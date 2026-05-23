@extends('layouts.app')

@section('title', 'Управление брендами')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">Бренды</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">Добавить бренд</h5>
                <form method="POST" action="{{ route('admin.brands.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Название</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Добавить</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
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
                        @foreach($brands as $brand)
                            <tr>
                                <td class="ps-4">{{ $brand->id }}</a></td>
                                <td>{{ $brand->name }}</a></td>
                                <td>{{ $brand->slug }}</a></td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                                    <form method="POST" action="{{ route('admin.brands.delete', $brand->id) }}" style="display:inline;" onsubmit="return confirm('Удалить бренд?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                    </form>
                                </a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection