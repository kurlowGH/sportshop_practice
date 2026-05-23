@extends('layouts.app')

@section('title', 'Управление отзывами')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fs-2 fw-semibold">Отзывы</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Пользователь</th>
                    <th>Товар</th>
                    <th>Оценка</th>
                    <th>Отзыв</th>
                    <th>Статус</th>
                    <th class="text-end pe-4">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reviews as $review)
                    <tr>
                        <td class="ps-4">{{ $review->id }}</a></td>
                        <td>{{ $review->user->name ?? '-' }}</a></td>
                        <td>{{ $review->product->name ?? '-' }}</a></td>
                        <td>{{ $review->rating }}/5</a></td>
                        <td style="max-width: 200px;">{{ Str::limit($review->comment, 50) }}</a></td>
                        <td>
                            @if($review->status == 'pending')
                                <span class="badge bg-warning text-dark">На модерации</span>
                            @elseif($review->status == 'approved')
                                <span class="badge bg-success">Одобрен</span>
                            @else
                                <span class="badge bg-danger">Отклонён</span>
                            @endif
                        </a></td>
                        <td class="text-end pe-4">
                            @if($review->status == 'pending')
                                <form method="POST" action="{{ route('admin.reviews.approve', $review->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Одобрить</button>
                                </form>
                                <form method="POST" action="{{ route('admin.reviews.reject', $review->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Отклонить</button>
                                </form>
                            @endif
                            @if($review->status == 'approved' || $review->status == 'rejected')
                                <form method="POST" action="{{ route('admin.reviews.delete', $review->id) }}" style="display:inline;" onsubmit="return confirm('Удалить отзыв?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                </form>
                            @endif
                        </a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection