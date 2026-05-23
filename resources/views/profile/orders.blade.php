@extends('layouts.app')

@section('title', 'Мои заказы')
@section('content')

<h1 class="fs-2 fw-bold mb-4">Мои заказы</h1>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Меню</h5>
            <ul class="list-unstyled">
                <li class="mb-2"><a href="{{ route('profile.index') }}" class="text-dark text-decoration-none">Мои данные</a></li>
                <li class="mb-2"><a href="{{ route('profile.orders') }}" class="text-primary fw-semibold">Мои заказы</a></li>
                <li class="mb-2"><a href="{{ route('profile.edit') }}" class="text-dark text-decoration-none">Редактировать профиль</a></li>
                <li><a href="{{ route('logout') }}" class="text-danger text-decoration-none">Выйти</a></li>
            </ul>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            @if(isset($orders) && $orders->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>№ заказа</th>
                                <th>Дата</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->id }}</a></td>
                                    <td>{{ $order->created_at->format('d.m.Y') }}</a></td>
                                    <td>{{ number_format($order->total) }} ₽</a></td>
                                    <td>
                                        @php
                                            $statusMap = [
                                                'pending' => 'Ожидает',
                                                'processing' => 'В обработке',
                                                'shipped' => 'Отправлен',
                                                'delivered' => 'Доставлен',
                                                'cancelled' => 'Отменён'
                                            ];
                                        @endphp
                                        {{ $statusMap[$order->status] ?? $order->status }}
                                    </a></td>
                                    <td><a href="{{ route('profile.order.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Детали</a></a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-4 mb-0">У вас пока нет заказов</p>
            @endif
        </div>
    </div>
</div>

@endsection