<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Review;
use App\Models\Article;
use App\Models\Promotion;
use App\Models\Setting;
use App\Models\User;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещён. Только для администратора.');
        }
    }

    public function index()
    {
        $this->checkAdmin();
        $stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'users' => User::count(),
            'reviews' => Review::where('status', 'pending')->count(),
        ];
        return view('admin.index', compact('stats'));
    }

    // ========== ТОВАРЫ ==========
    public function products()
    {
        $this->checkAdmin();
        $products = Product::with('category', 'brand')->orderBy('id', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    public function productCreate()
    {
        $this->checkAdmin();
        $categories = Category::all();
        $brands = Brand::all();
        $sizes = Size::all();
        return view('admin.product_form', compact('categories', 'brands', 'sizes'));
    }

    public function productStore(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'stock' => 'required|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        $product = Product::create($request->only(['name', 'slug', 'description', 'price', 'old_price', 'category_id', 'brand_id', 'stock']));

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
            $product->save();
        }

        if ($request->has('sizes')) {
            $product->sizes()->sync($request->sizes);
        }

        return redirect()->route('admin.products')->with('success', 'Товар добавлен');
    }

    public function productEdit($id)
    {
        $this->checkAdmin();
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        $sizes = Size::all();
        return view('admin.product_form', compact('product', 'categories', 'brands', 'sizes'));
    }

    public function productUpdate(Request $request, $id)
    {
        $this->checkAdmin();
        $product = Product::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products,slug,' . $id,
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'stock' => 'required|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        $product->update($request->only(['name', 'slug', 'description', 'price', 'old_price', 'category_id', 'brand_id', 'stock']));

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
            $product->save();
        }

        if ($request->has('sizes')) {
            $product->sizes()->sync($request->sizes);
        } else {
            $product->sizes()->sync([]);
        }

        return redirect()->route('admin.products')->with('success', 'Товар обновлён');
    }

    public function productDelete($id)
    {
        $this->checkAdmin();
        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Товар удалён');
    }

    // ========== КАТЕГОРИИ ==========
    public function categories()
    {
        $this->checkAdmin();
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function categoryStore(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories',
        ]);
        Category::create($request->only(['name', 'slug']));
        return redirect()->route('admin.categories')->with('success', 'Категория добавлена');
    }

    public function categoryEdit($id)
    {
        $this->checkAdmin();
        $category = Category::findOrFail($id);
        return view('admin.category_form', compact('category'));
    }

    public function categoryUpdate(Request $request, $id)
    {
        $this->checkAdmin();
        $category = Category::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug,' . $id,
        ]);
        $category->update($request->only(['name', 'slug']));
        return redirect()->route('admin.categories')->with('success', 'Категория обновлена');
    }

    public function categoryDelete($id)
    {
        $this->checkAdmin();
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Категория удалена');
    }

    // ========== БРЕНДЫ ==========
    public function brands()
    {
        $this->checkAdmin();
        $brands = Brand::all();
        return view('admin.brands', compact('brands'));
    }

    public function brandStore(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:brands',
        ]);
        Brand::create($request->only(['name', 'slug']));
        return redirect()->route('admin.brands')->with('success', 'Бренд добавлен');
    }

    public function brandEdit($id)
    {
        $this->checkAdmin();
        $brand = Brand::findOrFail($id);
        return view('admin.brand_form', compact('brand'));
    }

    public function brandUpdate(Request $request, $id)
    {
        $this->checkAdmin();
        $brand = Brand::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:brands,slug,' . $id,
        ]);
        $brand->update($request->only(['name', 'slug']));
        return redirect()->route('admin.brands')->with('success', 'Бренд обновлён');
    }

    public function brandDelete($id)
    {
        $this->checkAdmin();
        $brand = Brand::findOrFail($id);
        $brand->delete();
        return redirect()->route('admin.brands')->with('success', 'Бренд удалён');
    }

    // ========== ЗАКАЗЫ ==========
    public function orders()
    {
        $this->checkAdmin();
        $orders = Order::with('user')->orderBy('id', 'desc')->get();
        return view('admin.orders', compact('orders'));
    }

    public function orderUpdate(Request $request, $id)
    {
        $this->checkAdmin();
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return redirect()->route('admin.orders')->with('success', 'Статус заказа обновлён');
    }

    // ========== ОТЗЫВЫ ==========
    public function reviews()
    {
        $this->checkAdmin();
        $reviews = Review::with('user', 'product')->orderBy('id', 'desc')->get();
        return view('admin.reviews', compact('reviews'));
    }

    public function reviewApprove($id)
    {
        $this->checkAdmin();
        $review = Review::findOrFail($id);
        $review->update(['status' => 'approved']);
        return redirect()->route('admin.reviews')->with('success', 'Отзыв опубликован');
    }

    public function reviewReject($id)
    {
        $this->checkAdmin();
        $review = Review::findOrFail($id);
        $review->update(['status' => 'rejected']);
        return redirect()->route('admin.reviews')->with('success', 'Отзыв отклонён');
    }

    public function reviewDelete($id)
    {
        $this->checkAdmin();
        $review = Review::findOrFail($id);
        $review->delete();
        return redirect()->route('admin.reviews')->with('success', 'Отзыв удалён');
    }

    // ========== ПОЛЬЗОВАТЕЛИ ==========
    public function users()
    {
        $this->checkAdmin();
        $users = User::orderBy('id', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function userMakeAdmin($id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        $user->update(['role' => 'admin']);
        return redirect()->route('admin.users')->with('success', 'Пользователь назначен администратором');
    }

    public function userMakeUser($id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        $user->update(['role' => 'user']);
        return redirect()->route('admin.users')->with('success', 'Права администратора сняты');
    }

    public function userDelete($id)
    {
        $this->checkAdmin();
        if ($id == Auth::id()) {
            return back()->with('error', 'Нельзя удалить самого себя');
        }
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Пользователь удалён');
    }

    // ========== СТАТЬИ ==========
    public function articles()
    {
        $this->checkAdmin();
        $articles = Article::orderBy('id', 'desc')->get();
        return view('admin.articles', compact('articles'));
    }

    public function articleCreate()
    {
        $this->checkAdmin();
        return view('admin.article_form');
    }

    public function articleStore(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:articles',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);
        
        $article = Article::create($request->only(['title', 'slug', 'short_description', 'content']));
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $article->image = $path;
            $article->save();
        }
        
        return redirect()->route('admin.articles')->with('success', 'Статья добавлена');
    }

    public function articleEdit($id)
    {
        $this->checkAdmin();
        $article = Article::findOrFail($id);
        return view('admin.article_form', compact('article'));
    }

    public function articleUpdate(Request $request, $id)
    {
        $this->checkAdmin();
        $article = Article::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:articles,slug,' . $id,
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);
        
        $article->update($request->only(['title', 'slug', 'short_description', 'content']));
        
        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $path = $request->file('image')->store('articles', 'public');
            $article->image = $path;
            $article->save();
        }
        
        return redirect()->route('admin.articles')->with('success', 'Статья обновлена');
    }

    public function articleDelete($id)
    {
        $this->checkAdmin();
        $article = Article::findOrFail($id);
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $article->delete();
        return redirect()->route('admin.articles')->with('success', 'Статья удалена');
    }
    
    // ========== АКЦИИ ==========
    public function promotions()
    {
        $this->checkAdmin();
        $promotions = Promotion::orderBy('id', 'desc')->get();
        return view('admin.promotions', compact('promotions'));
    }

    public function promotionCreate()
    {
        $this->checkAdmin();
        return view('admin.promotion_form');
    }

    public function promotionStore(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_percent' => 'nullable|integer|min:1|max:100',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after_or_equal:valid_from',
            'image' => 'nullable|image|max:2048',
        ]);
        
        $promotion = Promotion::create($request->only(['title', 'description', 'discount_percent', 'valid_from', 'valid_to']));
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('promotions', 'public');
            $promotion->image = $path;
            $promotion->save();
        }
        
        return redirect()->route('admin.promotions')->with('success', 'Акция добавлена');
    }

    public function promotionEdit($id)
    {
        $this->checkAdmin();
        $promotion = Promotion::findOrFail($id);
        return view('admin.promotion_form', compact('promotion'));
    }

    public function promotionUpdate(Request $request, $id)
    {
        $this->checkAdmin();
        $promotion = Promotion::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_percent' => 'nullable|integer|min:1|max:100',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after_or_equal:valid_from',
            'image' => 'nullable|image|max:2048',
        ]);
        
        $promotion->update($request->only(['title', 'description', 'discount_percent', 'valid_from', 'valid_to']));
        
        if ($request->hasFile('image')) {
            if ($promotion->image) {
                Storage::disk('public')->delete($promotion->image);
            }
            $path = $request->file('image')->store('promotions', 'public');
            $promotion->image = $path;
            $promotion->save();
        }
        
        return redirect()->route('admin.promotions')->with('success', 'Акция обновлена');
    }

    public function promotionDelete($id)
    {
        $this->checkAdmin();
        $promotion = Promotion::findOrFail($id);
        if ($promotion->image) {
            Storage::disk('public')->delete($promotion->image);
        }
        $promotion->delete();
        return redirect()->route('admin.promotions')->with('success', 'Акция удалена');
    }

    // ========== НАСТРОЙКИ ==========
    public function settings()
    {
        $this->checkAdmin();
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string|max:500',
            'map_url' => 'nullable|url',
        ]);

        foreach ($request->only(['phone', 'email', 'address', 'map_url']) as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.settings')->with('success', 'Настройки сохранены');
    }

    // ========== ОТЧЁТЫ И СТАТИСТИКА ==========
    public function reports()
    {
        $this->checkAdmin();
        
        $stats = [
            'total_orders' => Order::count(),
            'total_revenue' => Order::sum('total'),
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'pending_reviews' => Review::where('status', 'pending')->count(),
        ];
        
        $ordersByDay = Order::selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total) as total')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();
        
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('order_items.product_id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
        
        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();
        
        $topUsers = Order::selectRaw('user_id, SUM(total) as total_spent')
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total_spent', 'desc')
            ->limit(5)
            ->get();
        
        $topCategories = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.reports', compact('stats', 'ordersByDay', 'topProducts', 'ordersByStatus', 'topUsers', 'topCategories'));
    }
}