@extends('layouts.app')

@section('title', 'Управление акциями')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">Акции</h1>
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary">+ Добавить акцию</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Название</th>
                    <th>Скидка</th>
                    <th>Период</th>
                    <th>Статус</th>
                    <th class="text-end pe-4">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($promotions as $promotion)
                    @php
                        $today = date('Y-m-d');
                        $isActive = ($promotion->valid_from <= $today && $promotion->valid_to >= $today);
                    @endphp
                    <tr>
                        <td class="ps-4">{{ $promotion->id }}</td>
                        <td>{{ $promotion->title }}</td>
                        <td>{{ $promotion->discount_percent ? $promotion->discount_percent . '%' : '-' }}</td>
                        <td>{{ $promotion->valid_from }} — {{ $promotion->valid_to }}</td>
                        <td>
                            @if($isActive)
                                <span class="badge bg-success">Активна</span>
                            @else
                                <span class="badge bg-secondary">Завершена</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.promotions.edit', $promotion->id) }}" class="btn btn-sm btn-outline-primary">Редактировать</a>
                            <form method="POST" action="{{ route('admin.promotions.delete', $promotion->id) }}" style="display:inline;" onsubmit="return confirm('Удалить акцию?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection