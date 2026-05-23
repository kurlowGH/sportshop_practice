@extends('layouts.app')

@section('title', 'Контакты')
@section('content')

<div class="row justify-content-center mb-5">
    <div class="col-lg-8 text-center">
        <h1 class="display-4 fw-bold mb-3">Контакты</h1>
        <p class="lead text-muted">Всегда на связи</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-4">Контактная информация</h5>
            
            <div class="mb-4">
                <div class="fw-semibold mb-1">Телефон</div>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}" class="text-decoration-none">{{ $settings['phone'] }}</a>
            </div>
            
            <div class="mb-4">
                <div class="fw-semibold mb-1">Email</div>
                <a href="mailto:{{ $settings['email'] }}" class="text-decoration-none">{{ $settings['email'] }}</a>
            </div>
            
            <div class="mb-4">
                <div class="fw-semibold mb-1">Адрес</div>
                <p class="mb-0">{{ $settings['address'] }}</p>
            </div>
            
            <div class="mb-4">
                <div class="fw-semibold mb-1">Режим работы</div>
                <p class="mb-0">Пн-Пт: 10:00 - 20:00</p>
                <p class="mb-0">Сб-Вс: 11:00 - 18:00</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-7 mb-4">
        <div class="bg-white rounded-4 overflow-hidden shadow-sm">
            <div id="map" style="height: 400px; width: 100%;"></div>
        </div>
    </div>
</div>

<div class="bg-white rounded-4 p-4 text-center mt-2">
    <p class="mb-0">Нужна помощь? <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}" class="fw-semibold">Позвоните нам</a></p>
</div>

@endsection

@push('scripts')
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU" type="text/javascript"></script>
<script>
    ymaps.ready(init);
    function init(){
        var myMap = new ymaps.Map("map", {
            center: [55.751574, 37.573856],
            zoom: 14,
            controls: ['zoomControl', 'fullscreenControl']
        });
        var myPlacemark = new ymaps.Placemark([55.751574, 37.573856], {
            hintContent: 'SPORTLINE',
            balloonContent: 'Наш магазин здесь'
        });
        myMap.geoObjects.add(myPlacemark);
    }
</script>
@endpush