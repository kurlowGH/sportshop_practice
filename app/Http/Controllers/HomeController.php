<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Article;
use App\Models\Promotion;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::take(6)->get();
        $articles = Article::latest()->take(3)->get();
        $today = date('Y-m-d');
        $promotions = Promotion::where('valid_from', '<=', $today)
            ->where('valid_to', '>=', $today)
            ->take(3)
            ->get();
        
        return view('home', compact('products', 'articles', 'promotions'));
    }

    public function about()
    {
        return view('about');
    }

    public function contacts()
    {
        $settings = [
            'phone' => Setting::where('key', 'phone')->first()->value ?? '+7 (495) 123-45-67',
            'email' => Setting::where('key', 'email')->first()->value ?? 'info@sportshop.ru',
            'address' => Setting::where('key', 'address')->first()->value ?? 'г. Москва, ул. Спортивная, д. 10',
            'map_url' => Setting::where('key', 'map_url')->first()->value ?? '#',
        ];
        return view('contacts', compact('settings'));
    }
}