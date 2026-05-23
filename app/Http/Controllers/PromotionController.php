<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\Product;

class PromotionController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');
        
        // Активные акции
        $promotions = Promotion::where('valid_from', '<=', $today)
            ->where('valid_to', '>=', $today)
            ->orderBy('id', 'desc')
            ->get();
        
        // Товары со скидкой (старая цена > текущей)
        $discountProducts = Product::whereNotNull('old_price')
            ->whereRaw('old_price > price')
            ->orderBy('id', 'desc')
            ->get();
        
        return view('promotions.index', compact('promotions', 'discountProducts'));
    }
}