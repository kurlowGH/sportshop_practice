<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\SitemapController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Главная и статические страницы
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contacts', [HomeController::class, 'contacts'])->name('contacts');

// Статьи (публичные)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Акции (публичные)
Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index']);

// Авторизация
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Каталог
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

// Отзывы
Route::post('/product/{product}/review', [ReviewController::class, 'store'])->name('reviews.store');

// Личный кабинет (только для авторизованных)
Route::prefix('profile')->middleware('auth')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/orders', [ProfileController::class, 'orders'])->name('profile.orders');
    Route::get('/orders/{id}', [ProfileController::class, 'orderShow'])->name('profile.order.show');
});

// Оформление заказа (только для авторизованных)
Route::prefix('checkout')->middleware('auth')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/', [CheckoutController::class, 'store'])->name('checkout.store');
});

// Админ панель
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    
    // Товары
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/create', [AdminController::class, 'productCreate'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'productStore'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'productEdit'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminController::class, 'productUpdate'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'productDelete'])->name('admin.products.delete');
    
    // Категории
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'categoryStore'])->name('admin.categories.store');
    Route::get('/categories/{id}/edit', [AdminController::class, 'categoryEdit'])->name('admin.categories.edit');
    Route::put('/categories/{id}', [AdminController::class, 'categoryUpdate'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'categoryDelete'])->name('admin.categories.delete');
    
    // Бренды
    Route::get('/brands', [AdminController::class, 'brands'])->name('admin.brands');
    Route::post('/brands', [AdminController::class, 'brandStore'])->name('admin.brands.store');
    Route::get('/brands/{id}/edit', [AdminController::class, 'brandEdit'])->name('admin.brands.edit');
    Route::put('/brands/{id}', [AdminController::class, 'brandUpdate'])->name('admin.brands.update');
    Route::delete('/brands/{id}', [AdminController::class, 'brandDelete'])->name('admin.brands.delete');
    
    // Заказы
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::put('/orders/{id}', [AdminController::class, 'orderUpdate'])->name('admin.orders.update');
    
    // Отзывы
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('admin.reviews');
    Route::post('/reviews/{id}/approve', [AdminController::class, 'reviewApprove'])->name('admin.reviews.approve');
    Route::post('/reviews/{id}/reject', [AdminController::class, 'reviewReject'])->name('admin.reviews.reject');
    Route::delete('/reviews/{id}', [AdminController::class, 'reviewDelete'])->name('admin.reviews.delete');
    
    // Пользователи
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users/{id}/make-admin', [AdminController::class, 'userMakeAdmin'])->name('admin.users.makeAdmin');
    Route::post('/users/{id}/make-user', [AdminController::class, 'userMakeUser'])->name('admin.users.makeUser');
    Route::delete('/users/{id}', [AdminController::class, 'userDelete'])->name('admin.users.delete');
    
    // Статьи
    Route::get('/articles', [AdminController::class, 'articles'])->name('admin.articles');
    Route::get('/articles/create', [AdminController::class, 'articleCreate'])->name('admin.articles.create');
    Route::post('/articles', [AdminController::class, 'articleStore'])->name('admin.articles.store');
    Route::get('/articles/{id}/edit', [AdminController::class, 'articleEdit'])->name('admin.articles.edit');
    Route::put('/articles/{id}', [AdminController::class, 'articleUpdate'])->name('admin.articles.update');
    Route::delete('/articles/{id}', [AdminController::class, 'articleDelete'])->name('admin.articles.delete');
    
    // Акции
    Route::get('/promotions', [AdminController::class, 'promotions'])->name('admin.promotions');
    Route::get('/promotions/create', [AdminController::class, 'promotionCreate'])->name('admin.promotions.create');
    Route::post('/promotions', [AdminController::class, 'promotionStore'])->name('admin.promotions.store');
    Route::get('/promotions/{id}/edit', [AdminController::class, 'promotionEdit'])->name('admin.promotions.edit');
    Route::put('/promotions/{id}', [AdminController::class, 'promotionUpdate'])->name('admin.promotions.update');
    Route::delete('/promotions/{id}', [AdminController::class, 'promotionDelete'])->name('admin.promotions.delete');
    
    // Настройки сайта
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::put('/settings', [AdminController::class, 'settingsUpdate'])->name('admin.settings.update');
    
    // Отчёты и статистика
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
});