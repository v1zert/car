@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->content), 160))

@section('content')
<section class="article-detail-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="article-detail-card">
                    <div class="article-detail-header">
                        <a href="{{ route('articles.index') }}" class="back-link">← Все статьи</a>
                        <h1>{{ $article->title }}</h1>
                        <div class="article-detail-meta">
                            @if($article->published_at)
                                <span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($article->published_at)->format('d.m.Y') }}</span>
                            @endif
                            @if($article->author_name)
                                <span><i class="bi bi-person"></i> {{ $article->author_name }}</span>
                            @endif
                        </div>
                    </div>
                    @if($article->image)
                        <div class="article-detail-image">
                            <img src="{{ asset('public/img/' . $article->image) }}" alt="{{ $article->title }}">
                        </div>
                    @endif
                    <div class="article-detail-content">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                    <div class="article-detail-footer">
                        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">К списку статей</a>
                        <a href="{{ route('appointments.create') }}" class="btn btn-danger">Записаться</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection