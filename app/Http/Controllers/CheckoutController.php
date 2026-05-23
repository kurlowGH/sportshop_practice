<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->with('items.product', 'items.size')->first();
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }
        
        $user = Auth::user();
        $total = $cart->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
        
        return view('checkout.index', compact('cart', 'user', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'delivery_address' => 'required|string|min:5',
            'phone' => 'required|string|min:10',
            'comment' => 'nullable|string',
        ]);

        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $total = $cart->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // Создаём заказ
        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending',
            'payment_method' => 'cash_on_delivery',
            'delivery_address' => $request->delivery_address,
            'phone' => $request->phone,
            'comment' => $request->comment,
        ]);

        // Переносим товары из корзины в заказ
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'size_id' => $item->size_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ]);

            // Уменьшаем количество товара на складе
            $product = $item->product;
            $product->stock -= $item->quantity;
            $product->save();
        }

        // Очищаем корзину
        $cart->items()->delete();

        return redirect()->route('profile.order.show', $order->id)->with('success', 'Заказ успешно оформлен!');
    }
}