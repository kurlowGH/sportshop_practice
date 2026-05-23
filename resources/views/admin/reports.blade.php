@extends('layouts.app')

@section('title', 'Отчёты и статистика')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fs-2 fw-bold mb-1">Отчёты и статистика</h1>
        <p class="text-muted small">Аналитика продаж и активности</p>
    </div>
    <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Назад</a>
</div>

<div class="row g-4 mb-5">
    <div class="col-sm-6 col-md-3">
        <div class="bg-white rounded-4 p-3 text-center shadow-sm">
            <div class="fs-3 fw-bold text-primary">{{ $stats['total_orders'] ?? 0 }}</div>
            <p class="text-muted small mb-0">Всего заказов</p>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="bg-white rounded-4 p-3 text-center shadow-sm">
            <div class="fs-3 fw-bold text-primary">{{ number_format($stats['total_revenue'] ?? 0) }} ₽</div>
            <p class="text-muted small mb-0">Общая выручка</p>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="bg-white rounded-4 p-3 text-center shadow-sm">
            <div class="fs-3 fw-bold text-primary">{{ $stats['total_users'] ?? 0 }}</div>
            <p class="text-muted small mb-0">Пользователей</p>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="bg-white rounded-4 p-3 text-center shadow-sm">
            <div class="fs-3 fw-bold text-primary">{{ $stats['total_products'] ?? 0 }}</div>
            <p class="text-muted small mb-0">Товаров в каталоге</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Заказы за последние 7 дней</h5>
            @if(isset($ordersByDay) && $ordersByDay->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Дата</th>
                                <th>Кол-во заказов</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ordersByDay as $day)
                                <tr>
                                    <td>{{ $day->date }}</a></td>
                                    <td>{{ $day->count }}</a></td>
                                    <td>{{ number_format($day->total) }} ₽</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-3">Нет данных</p>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Заказы по статусам</h5>
            @if(isset($ordersByStatus) && $ordersByStatus->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Статус</th>
                                <th>Количество</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $statusMap = [
                                    'pending' => 'Ожидает',
                                    'processing' => 'В обработке',
                                    'shipped' => 'Отправлен',
                                    'delivered' => 'Доставлен',
                                    'cancelled' => 'Отменён'
                                ];
                            @endphp
                            @foreach($ordersByStatus as $status)
                                <tr>
                                    <td>{{ $statusMap[$status->status] ?? $status->status }}</a></td>
                                    <td>{{ $status->count }}</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-3">Нет данных</p>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Топ-5 самых продаваемых товаров</h5>
            @if(isset($topProducts) && $topProducts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Продано, шт</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</a></td>
                                    <td>{{ $product->total_sold }}</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-3">Нет данных</p>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Топ-5 категорий по продажам</h5>
            @if(isset($topCategories) && $topCategories->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Категория</th>
                                <th>Продано, шт</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topCategories as $category)
                                <tr>
                                    <td>{{ $category->name }}</a></td>
                                    <td>{{ $category->total_sold }}</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-3">Нет данных</p>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Топ-5 покупателей</h5>
            @if(isset($topUsers) && $topUsers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Покупатель</th>
                                <th>Сумма заказов</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topUsers as $user)
                                <tr>
                                    <td>{{ $user->user->name ?? 'Неизвестен' }}</a></td>
                                    <td>{{ number_format($user->total_spent) }} ₽</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-3">Нет данных</p>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Быстрые действия</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.orders') }}" class="btn btn-outline-primary rounded-pill px-3">К заказам</a>
                <a href="{{ route('admin.reviews') }}" class="btn btn-outline-primary rounded-pill px-3">К отзывам</a>
                <a href="{{ route('admin.products') }}" class="btn btn-outline-primary rounded-pill px-3">К товарам</a>
            </div>
            <div class="mt-3 pt-2 border-top">
                <p class="small mb-1"><strong>Ожидают обработки:</strong> {{ $stats['pending_orders'] ?? 0 }} заказов</p>
                <p class="small mb-0"><strong>Ожидают модерации:</strong> {{ $stats['pending_reviews'] ?? 0 }} отзывов</p>
            </div>
        </div>
    </div>
</div>

@endsection