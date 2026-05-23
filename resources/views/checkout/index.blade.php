@extends('layouts.app')

@section('title', 'Оформление заказа')
@section('content')

<h1 class="fs-2 fw-bold mb-4">Оформление заказа</h1>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Данные для доставки</h5>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Имя</label>
                    <input type="text" class="form-control" value="{{ $user->name }}" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Телефон <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Адрес доставки <span class="text-danger">*</span></label>
                    <textarea name="delivery_address" class="form-control" rows="3" required>{{ old('delivery_address', $user->address) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Комментарий</label>
                    <textarea name="comment" class="form-control" rows="2">{{ old('comment') }}</textarea>
                </div>
                <div class="mb-3">
                    <p class="small text-muted">Способ оплаты: <strong>Наличными при получении</strong></p>
                </div>
                <button type="submit" class="btn btn-primary rounded-pill px-5">Подтвердить заказ</button>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Назад</a>
            </form>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Ваш заказ</h5>
            @foreach($cart->items as $item)
                <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                    <div>
                        <span class="fw-semibold">{{ $item->product->name }}</span><br>
                        <small class="text-muted">{{ $item->size->name ?? '—' }} x {{ $item->quantity }}</small>
                    </div>
                    <span>{{ number_format($item->price * $item->quantity) }} ₽</span>
                </div>
            @endforeach
            <div class="d-flex justify-content-between mt-3 pt-2">
                <strong>Итого:</strong>
                <strong class="text-primary">{{ number_format($total) }} ₽</strong>
            </div>
        </div>
    </div>
</div>

@endsection