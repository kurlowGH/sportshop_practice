@extends('layouts.app')

@section('title', 'Управление заказами')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">Заказы</h1>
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
                    <th>Покупатель</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th class="text-end pe-4">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td class="ps-4">{{ $order->id }}</td>
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td>{{ number_format($order->total) }} ₽</td>
                        <td>
                            <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" style="display:inline;">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm" style="width: auto; display: inline-block;" onchange="this.form.submit()">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Ожидает</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>В обработке</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Отправлен</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Доставлен</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Отменён</option>
                                </select>
                            </form>
                        </td>
                        <td>{{ $order->created_at->format('d.m.Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('profile.order.show', $order->id) }}" class="btn btn-sm btn-outline-primary">Просмотр</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection