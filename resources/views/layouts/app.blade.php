<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'SPORTLINE - интернет-магазин спортивной одежды')">
    <title>SPORTLINE - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f5f7fc;
            color: #1a1a2e;
        }
        .navbar {
            background: white;
            box-shadow: 0 2px 20px rgba(0,0,0,0.03);
            padding: 15px 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: -1px;
            color: #0d6efd !important;
        }
        .nav-link {
            font-weight: 500;
            font-size: 0.9rem;
            color: #1a1a2e !important;
            transition: color 0.2s;
        }
        .nav-link:hover {
            color: #0d6efd !important;
        }
        .btn-primary {
            background: #0d6efd;
            border: none;
            border-radius: 30px;
            padding: 10px 24px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.2s;
        }
        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        .btn-outline-primary {
            border: 2px solid #0d6efd;
            border-radius: 30px;
            color: #0d6efd;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.2s;
        }
        .btn-outline-primary:hover {
            background: #0d6efd;
            color: white;
            transform: translateY(-2px);
        }
        .product-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            transition: 0.2s;
            border: 1px solid #eee;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        }
        .footer {
            background: white;
            border-top: 1px solid #eee;
            padding: 40px 0;
            margin-top: 60px;
        }
        .price-old {
            text-decoration: line-through;
            color: #999;
            font-size: 0.85rem;
        }
        .price-current {
            color: #0d6efd;
            font-weight: 700;
            font-size: 1.2rem;
        }
        .badge-discount {
            background: #ff4757;
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .call-btn {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #0d6efd;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 20px rgba(13,110,253,0.4);
            transition: 0.2s;
            z-index: 1000;
        }
        .call-btn:hover {
            transform: scale(1.05);
            background: #0b5ed7;
        }
        @media (max-width: 768px) {
            .product-card {
                padding: 15px;
            }
            .call-btn {
                width: 45px;
                height: 45px;
                bottom: 20px;
                right: 20px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">SPORTLINE</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/">Главная</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('catalog.index') }}">Каталог</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">Корзина</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">О нас</a></li>
                <li class="nav-item"><a class="nav-link" href="/contacts">Контакты</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('articles.index') }}">Статьи</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('promotions.index') }}">Акции</a></li>
            </ul>
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Вход</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Регистрация</a></li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(Auth::user()->role == 'admin')
                                <li><a class="dropdown-item" href="{{ route('admin.index') }}">Админ панель</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('profile.index') }}">Личный кабинет</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('logout') }}">Выйти</a></li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @yield('content')
    </div>
</main>

<footer class="footer">
    <div class="container text-center">
        <p class="mb-0 text-muted small">SPORTLINE — спортивная одежда для активной жизни</p>
    </div>
</footer>

@php
    $phone = \App\Models\Setting::where('key', 'phone')->first()->value ?? '+7 (495) 123-45-67';
@endphp
<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="call-btn">
    <i class="fas fa-phone fa-lg text-white"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>