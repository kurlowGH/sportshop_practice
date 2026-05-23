@extends('layouts.app')

@section('title', 'Вход')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="text-center mb-4">
            <h1 class="fs-2 fw-bold">Вход</h1>
            <p class="text-muted small">Войдите в свой аккаунт</p>
        </div>

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm">
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">Войти</button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Нет аккаунта? <a href="{{ route('register') }}" class="text-decoration-none">Зарегистрироваться</a></p>
            </div>
        </div>
    </div>
</div>

@endsection