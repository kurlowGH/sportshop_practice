@extends('layouts.app')

@section('title', 'Управление товарами')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-bold">Товары</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary rounded-pill px-4">+ Добавить товар</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-4 shadow-sm overflow-hidden">
    <table class="table table-hover mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-4">ID</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Бренд</th>
                <th>Цена</th>
                <th>Остаток</th>
                <th class="text-end pe-4">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td class="ps-4">{{ $product->id }}</a></td>
                    <td>{{ $product->name }}</a></td>
                    <td>{{ $product->category->name ?? '-' }}</a></td>
                    <td>{{ $product->brand->name ?? '-' }}</a></td>
                    <td>{{ number_format($product->price) }} ₽</a></td>
                    <td>{{ $product->stock }}</a></td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Изменить</a>
                        <form method="POST" action="{{ route('admin.products.delete', $product->id) }}" style="display:inline;" onsubmit="return confirm('Удалить товар?')">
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