@extends('layouts.app')

@section('title', 'Статьи')
@section('meta_description', 'Полезные статьи по обслуживанию и ремонту автомобилей.')

@section('content')
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="section-badge"><i class="bi bi-journal-bookmark-fill"></i> Статьи</div>
            <h1>Полезные материалы</h1>
            <p>Советы по уходу, диагностике и эксплуатации автомобиля</p>
        </div>
    </div>
</div>

<section class="articles-section">
    <div class="container">
        @if($articles->count() > 0)
            <div class="row g-4">
                @foreach($articles as $article)
                    <div class="col-lg-4 col-md-6">
                        <div class="article-card h-100">
                            <div class="article-image">
                                @if($article->image)
                                    <img src="{{ asset('public/img/' . $article->image) }}" alt="{{ $article->title }}">
                                @else
                                    <div class="article-image-placeholder"><i class="bi bi-file-text"></i></div>
                                @endif
                            </div>
                            <div class="article-body">
                                <div class="article-meta">
                                    @if($article->published_at)
                                        <span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($article->published_at)->format('d.m.Y') }}</span>
                                    @endif
                                    @if($article->author_name)
                                        <span><i class="bi bi-person"></i> {{ $article->author_name }}</span>
                                    @endif
                                </div>
                                <h2><a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a></h2>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 130) }}</p>
                                <a href="{{ route('articles.show', $article->slug) }}" class="article-link">Читать →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pagination-wrapper">{{ $articles->links() }}</div>
        @else
            <div class="empty-block">
                <div class="empty-icon"><i class="bi bi-journal-x"></i></div>
                <h5>Нет статей</h5>
                <p class="small">Раздел пополняется.</p>
            </div>
        @endif
    </div>
</section>
@endsection