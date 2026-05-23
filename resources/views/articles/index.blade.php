@extends('layouts.app')

@section('title', 'Статьи')
@section('content')

<h1 class="fs-2 fw-bold mb-4">Полезные статьи</h1>

<div class="row">
    @foreach($articles as $article)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="bg-white rounded-4 p-4 h-100 shadow-sm">
                @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded-4 mb-3" style="height: 180px; width: 100%; object-fit: cover;">
                @else
                    <div class="bg-light rounded-4 mb-3" style="height: 180px;"></div>
                @endif
                <h5 class="fw-bold mb-2">{{ $article->title }}</h5>
                <p class="small text-muted mb-3">{{ $article->short_description ?: 'Читайте полезную информацию' }}</p>
                <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Читать →</a>
            </div>
        </div>
    @endforeach
</div>

@endsection