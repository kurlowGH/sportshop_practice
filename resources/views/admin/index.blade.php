@extends('layouts.app')

@section('title', 'Админ панель')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fs-2 fw-bold mb-1">Админ панель</h1>
        <p class="text-muted small">Управление магазином</p>
    </div>
    <span class="bg-primary text-white px-3 py-2 rounded-pill small fw-semibold">{{ Auth::user()->name }}</span>
</div>

<div class="row g-4 mb-5">
    <div class="col-sm-6 col-lg-3">
        <div class="bg-white rounded-4 p-4 shadow-sm text-center">
            <div class="display-4 fw-bold text-primary">{{ $stats['products'] }}</div>
            <p class="text-muted mb-0">Товаров</p>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="bg-white rounded-4 p-4 shadow-sm text-center">
            <div class="display-4 fw-bold text-primary">{{ $stats['orders'] }}</div>
            <p class="text-muted mb-0">Заказов</p>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="bg-white rounded-4 p-4 shadow-sm text-center">
            <div class="display-4 fw-bold text-primary">{{ $stats['users'] }}</div>
            <p class="text-muted mb-0">Пользователей</p>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="bg-white rounded-4 p-4 shadow-sm text-center">
            <div class="display-4 fw-bold text-primary">{{ $stats['reviews'] }}</div>
            <p class="text-muted mb-0">Отзывов на модерации</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3 pb-2 border-bottom">Управление товарами</h5>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('admin.products') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Список товаров</a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Добавить товар</a>
                <a href="{{ route('admin.categories') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Категории</a>
                <a href="{{ route('admin.brands') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Бренды</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3 pb-2 border-bottom">Управление заказами</h5>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('admin.orders') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Все заказы</a>
                <a href="{{ route('admin.reports') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Отчёты и статистика</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3 pb-2 border-bottom">Управление контентом</h5>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('admin.articles') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Статьи</a>
                <a href="{{ route('admin.promotions') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Акции</a>
                <a href="{{ route('admin.reviews') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Отзывы</a>
                <a href="{{ route('admin.users') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Пользователи</a>
                <a href="{{ route('admin.settings') }}" class="btn btn-outline-primary rounded-pill text-start px-3">Настройки сайта</a>
            </div>
        </div>
    </div>
</div>

@endsection