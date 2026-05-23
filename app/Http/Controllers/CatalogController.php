<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Фильтр по категориям (массив)
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->whereIn('slug', (array)$request->category);
            });
        }

        // Фильтр по бренду
        if ($request->filled('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        // Фильтр по цене
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Фильтр по размеру
        if ($request->filled('size')) {
            $query->whereHas('sizes', function ($q) use ($request) {
                $q->where('sizes.id', $request->size);
            });
        }

        $products = $query->paginate(12);
        $categories = Category::all();
        $brands = Brand::all();
        $sizes = \App\Models\Size::all();

        return view('catalog.index', compact('products', 'categories', 'brands', 'sizes'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'brand', 'sizes', 'reviews' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->firstOrFail();

        return view('catalog.show', compact('product'));
    }
}