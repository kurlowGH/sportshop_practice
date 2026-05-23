@extends('layouts.app')

@section('title', 'Редактирование профиля')
@section('content')

<h1 class="fs-2 fw-bold mb-4">Редактирование профиля</h1>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Меню</h5>
            <ul class="list-unstyled">
                <li class="mb-2"><a href="{{ route('profile.index') }}" class="text-dark text-decoration-none">Мои данные</a></li>
                <li class="mb-2"><a href="{{ route('profile.orders') }}" class="text-dark text-decoration-none">Мои заказы</a></li>
                <li class="mb-2"><a href="{{ route('profile.edit') }}" class="text-primary fw-semibold">Редактировать профиль</a></li>
                <li><a href="{{ route('logout') }}" class="text-danger text-decoration-none">Выйти</a></li>
            </ul>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Личные данные</h5>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Имя</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Телефон</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Адрес доставки</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary rounded-pill px-4">Сохранить изменения</button>
                <a href="{{ route('profile.index') }}" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Отмена</a>
            </form>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Сменить пароль</h5>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Текущий пароль</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Новый пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-outline-primary rounded-pill px-4">Сменить пароль</button>
            </form>
        </div>
    </div>
</div>

@endsection