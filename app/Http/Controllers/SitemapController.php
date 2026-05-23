<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Article;
use App\Models\Promotion;

class SitemapController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();
        $articles = Article::all();
        $promotions = Promotion::all();
        
        return response()
            ->view('sitemap', compact('products', 'categories', 'articles', 'promotions'))
            ->header('Content-Type', 'text/xml');
    }
}