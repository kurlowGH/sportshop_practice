@extends('layouts.app')

@section('title', 'Корзина')
@section('content')

<h1 class="fs-2 fw-bold mb-4">Корзина</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($cart->items->count() > 0)
    @php $total = 0; @endphp
    @foreach($cart->items as $item)
        @php $subtotal = $item->price * $item->quantity; $total += $subtotal; @endphp
        <div class="bg-white rounded-4 p-4 mb-3 d-flex flex-wrap justify-content-between align-items-center cart-item" data-id="{{ $item->id }}" data-price="{{ $item->price }}">
            <div class="flex-grow-1">
                <h6 class="fw-bold mb-1">{{ $item->product->name }}</h6>
                <p class="small text-muted mb-0">Размер: {{ $item->size->name ?? '—' }} | Цена: {{ number_format($item->price) }} ₽</p>
            </div>
            <div class="d-flex align-items-center gap-3 mt-2 mt-sm-0">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-secondary rounded-circle btn-minus" style="width: 32px; height: 32px;">-</button>
                    <span class="item-qty fw-semibold" style="min-width: 40px; text-align: center;">{{ $item->quantity }}</span>
                    <button class="btn btn-sm btn-outline-secondary rounded-circle btn-plus" style="width: 32px; height: 32px;">+</button>
                </div>
                <div class="fw-semibold item-subtotal">{{ number_format($subtotal) }} ₽</div>
                <form method="POST" action="{{ route('cart.remove', $item) }}" class="remove-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-0" style="width: 32px; height: 32px;">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    @endforeach
    
    <div class="bg-white rounded-4 p-4 text-end">
        <h5 class="fw-bold">Итого: <span id="cart-total" class="text-primary">{{ number_format($total) }}</span> ₽</h5>
        @auth
            <a href="{{ route('checkout.index') }}" class="btn btn-primary rounded-pill px-5 mt-3">Оформить заказ</a>
        @else
            <p class="mt-3 mb-0">Для оформления заказа <a href="{{ route('login') }}">войдите</a> или <a href="{{ route('register') }}">зарегистрируйтесь</a>.</p>
        @endif
    </div>
@else
    <div class="bg-white rounded-4 p-5 text-center">
        <p class="text-muted mb-0">Корзина пуста</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary rounded-pill mt-3">Перейти в каталог</a>
    </div>
@endif

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-plus, .btn-minus').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            let itemDiv = this.closest('.cart-item');
            let itemId = itemDiv.dataset.id;
            let price = parseFloat(itemDiv.dataset.price);
            let qtySpan = itemDiv.querySelector('.item-qty');
            let currentQty = parseInt(qtySpan.innerText);
            let newQty = currentQty;
            
            if (this.classList.contains('btn-plus')) {
                newQty = currentQty + 1;
            } else if (this.classList.contains('btn-minus') && currentQty > 1) {
                newQty = currentQty - 1;
            }
            
            if (newQty === currentQty) return;
            
            let updateUrl = '{{ url("/cart/update") }}/' + itemId;
            let token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!token) {
                token = '{{ csrf_token() }}';
            }
            
            fetch(updateUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ quantity: newQty })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    qtySpan.innerText = newQty;
                    let subtotal = price * newQty;
                    itemDiv.querySelector('.item-subtotal').innerText = subtotal.toLocaleString() + ' ₽';
                    
                    let total = 0;
                    document.querySelectorAll('.cart-item').forEach(item => {
                        let qty = parseInt(item.querySelector('.item-qty').innerText);
                        let p = parseFloat(item.dataset.price);
                        total += qty * p;
                    });
                    document.getElementById('cart-total').innerText = total.toLocaleString();
                } else {
                    alert('Ошибка: ' + (data.error || 'Не удалось обновить корзину'));
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Ошибка при обновлении корзины');
            });
        });
    });
</script>
@endpush