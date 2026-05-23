@extends('layouts.app')

@section('title', $article->title)
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm">
            <h1 class="fs-2 fw-bold mb-3">{{ $article->title }}</h1>
            <p class="small text-muted mb-4">{{ $article->created_at->format('d.m.Y') }}</p>
            @if($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded-4 mb-4 w-100">
            @endif
            <div class="content">
                {!! nl2br(e($article->content)) !!}
            </div>
            <div class="mt-4">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary rounded-pill px-4">← Все статьи</a>
            </div>
        </div>
    </div>
</div>

@endsection