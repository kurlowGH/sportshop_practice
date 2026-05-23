@extends('layouts.app')

@section('title', 'Регистрация')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="text-center mb-4">
            <h1 class="fs-2 fw-bold">Регистрация</h1>
            <p class="text-muted small">Создайте новый аккаунт</p>
        </div>

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm">
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Имя</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">Зарегистрироваться</button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Уже есть аккаунт? <a href="{{ route('login') }}" class="text-decoration-none">Войти</a></p>
            </div>
        </div>
    </div>
</div>

@endsection