@extends('layouts.app')

@section('title', 'Заказ №' . $order->id)
@section('content')

<h1 class="fs-2 fw-bold mb-4">Заказ №{{ $order->id }}</h1>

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
            <p><strong>Дата заказа:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
            <p><strong>Статус:</strong> 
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
            </p>
            <p><strong>Способ оплаты:</strong> {{ $order->payment_method == 'cash_on_delivery' ? 'Наличными при получении' : $order->payment_method }}</p>
            <p><strong>Адрес доставки:</strong> {{ $order->delivery_address }}</p>
            <p><strong>Телефон:</strong> {{ $order->phone }}</p>
            @if($order->comment)
                <p><strong>Комментарий:</strong> {{ $order->comment }}</p>
            @endif

            <h3 class="fs-5 fw-bold mt-4 mb-3">Товары в заказе</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Размер</th>
                            <th>Цена</th>
                            <th>Кол-во</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product->name }}</a></td>
                                <td>{{ $item->size->name ?? '—' }}</a></td>
                                <td>{{ number_format($item->price) }} ₽</a></td>
                                <td>{{ $item->quantity }}</a></td>
                                <td>{{ number_format($item->price * $item->quantity) }} ₽</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Итого:</strong></td>
                            <td><strong>{{ number_format($order->total) }} ₽</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-4">
                <a href="{{ route('profile.orders') }}" class="btn btn-outline-secondary rounded-pill px-4">← Назад к списку заказов</a>
            </div>
        </div>
    </div>
</div>

@endsection