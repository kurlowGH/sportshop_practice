@extends('layouts.app')

@section('title', 'Настройки сайта')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">Настройки сайта</h1>
    <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">Назад</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Телефон для кнопки "Позвонить"</label>
                <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? '' }}" placeholder="+7 (495) 123-45-67">
                <small class="text-muted">Формат: +7 (XXX) XXX-XX-XX</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Email магазина</label>
                <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Адрес магазина</label>
                <textarea name="address" class="form-control" rows="2">{{ $settings['address'] ?? '' }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Ссылка на карту (Яндекс.Карты)</label>
                <input type="url" name="map_url" class="form-control" value="{{ $settings['map_url'] ?? '' }}">
            </div>

            <div class="d-flex justify-content-end pt-3">
                <button type="submit" class="btn btn-primary px-4">Сохранить настройки</button>
            </div>
        </form>
    </div>
</div>

@endsection