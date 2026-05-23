@extends('admin.layout')

@section('title', 'Управление статьями')

@section('page_title', 'Полезные статьи')

@section('content')

    @if(session('success'))
        <div class="alert alert-success admin-alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-stats-grid admin-stats-grid-3">

        <a href="{{ route('admin.articles.index') }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['all'] }}</span>
                <p>Все статьи</p>
            </div>
            <i class="bi bi-journal-text"></i>
        </a>

        <a href="{{ route('admin.articles.index', ['status' => 'published']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['published'] }}</span>
                <p>Опубликованы</p>
            </div>
            <i class="bi bi-check-circle-fill"></i>
        </a>

        <a href="{{ route('admin.articles.index', ['status' => 'hidden']) }}" class="admin-stat-card admin-stat-link">
            <div>
                <span>{{ $stats['hidden'] }}</span>
                <p>Скрыты</p>
            </div>
            <i class="bi bi-eye-slash-fill"></i>
        </a>

    </div>

    <div class="admin-card mt-4">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-funnel"></i>
                Фильтр статей
            </h2>
        </div>

        <form method="GET" action="{{ route('admin.articles.index') }}" class="admin-filter-form">

            <div class="row g-3 align-items-end">

                <div class="col-lg-6">
                    <label for="search" class="form-label">
                        Поиск
                    </label>

                    <input type="text"
                           id="search"
                           name="search"
                           class="form-control"
                           value="{{ $search }}"
                           placeholder="Заголовок, URL или текст статьи">
                </div>

                <div class="col-lg-3">
                    <label for="status" class="form-label">
                        Статус
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">Все статьи</option>

                        <option value="published" {{ $status === 'published' ? 'selected' : '' }}>
                            Опубликованные
                        </option>

                        <option value="hidden" {{ $status === 'hidden' ? 'selected' : '' }}>
                            Скрытые
                        </option>
                    </select>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-search me-1"></i>
                            Найти
                        </button>

                        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>

            </div>

        </form>

    </div>

    <div class="admin-card mt-4">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-journal-text"></i>
                Список статей
            </h2>

            <a href="{{ route('admin.articles.create') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Добавить статью
            </a>
        </div>

        @if($articles->count() > 0)

            <div class="table-responsive">
                <table class="table admin-table align-middle">

                    <thead>
                    <tr>
                        <th>Фото</th>
                        <th>Статья</th>
                        <th>Автор</th>
                        <th>Дата публикации</th>
                        <th>Статус</th>
                        <th class="text-end">Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($articles as $article)

                        <tr>
                            <td>
                                <div class="admin-article-image">
                                    @if($article->image)
                                        <img src="{{ asset('public/img/' . $article->image) }}" alt="{{ $article->title }}">
                                    @else
                                        <div class="admin-article-placeholder">
                                            <i class="bi bi-journal-text"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <strong>
                                    {{ $article->title }}
                                </strong>

                                <div class="admin-muted">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 90) }}
                                </div>

                                <div class="admin-muted">
                                    URL: <code>{{ $article->slug }}</code>
                                </div>
                            </td>

                            <td>
                                {{ $article->author_name ?? 'Не указан' }}
                            </td>

                            <td>
                                @if($article->published_at)
                                    {{ \Carbon\Carbon::parse($article->published_at)->format('d.m.Y H:i') }}
                                @else
                                    <span class="text-muted">
                                        —
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($article->is_published)
                                    <span class="admin-small-badge success">
                                        Опубликована
                                    </span>
                                @else
                                    <span class="admin-small-badge warning">
                                        Скрыта
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">

                                <div class="admin-actions-inline">

                                    @if($article->is_published)
                                        <a href="{{ route('articles.show', $article->slug) }}"
                                           target="_blank"
                                           class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endif

                                    <a href="{{ route('admin.articles.edit', $article->id) }}"
                                       class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.articles.toggle', $article->id) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-outline-warning btn-sm">
                                            @if($article->is_published)
                                                <i class="bi bi-eye-slash"></i>
                                            @else
                                                <i class="bi bi-eye"></i>
                                            @endif
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.articles.destroy', $article->id) }}"
                                          onsubmit="return confirm('Вы уверены, что хотите удалить статью?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>

                            </td>
                        </tr>

                    @endforeach
                    </tbody>

                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $articles->links() }}
            </div>

        @else

            <div class="admin-empty">
                <i class="bi bi-journal-x"></i>
                <p>Статьи не найдены.</p>
            </div>

        @endif

    </div>

@endsection
