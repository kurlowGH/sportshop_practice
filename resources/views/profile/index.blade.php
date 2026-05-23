@extends('layouts.app')

@section('title', 'Личный кабинет')
@section('content')

<h1 class="fs-2 fw-bold mb-4">Личный кабинет</h1>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Меню</h5>
            <ul class="list-unstyled">
                <li class="mb-2"><a href="{{ route('profile.index') }}" class="text-primary fw-semibold">Мои данные</a></li>
                <li class="mb-2"><a href="{{ route('profile.orders') }}" class="text-dark text-decoration-none">Мои заказы</a></li>
                <li class="mb-2"><a href="{{ route('profile.edit') }}" class="text-dark text-decoration-none">Редактировать профиль</a></li>
                <li><a href="{{ route('logout') }}" class="text-danger text-decoration-none">Выйти</a></li>
            </ul>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Мои данные</h5>
            <div class="row mb-2">
                <div class="col-4 fw-semibold">Имя:</div>
                <div class="col-8">{{ $user->name }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-semibold">Email:</div>
                <div class="col-8">{{ $user->email }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-semibold">Телефон:</div>
                <div class="col-8">{{ $user->phone ?: 'Не указан' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-semibold">Адрес:</div>
                <div class="col-8">{{ $user->address ?: 'Не указан' }}</div>
            </div>
            <div class="mt-3">
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary rounded-pill px-4">Редактировать</a>
            </div>
        </div>
    </div>
</div>

@endsection