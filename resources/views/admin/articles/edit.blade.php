@extends('admin.layout')

@section('title', 'Редактировать статью')

@section('page_title', 'Редактирование статьи')

@section('content')

    <div class="admin-card">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-pencil-square"></i>
                {{ $article->title }}
            </h2>

            <div class="d-flex gap-2">
                @if($article->is_published)
                    <a href="{{ route('articles.show', $article->slug) }}"
                       target="_blank"
                       class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-eye me-1"></i>
                        На сайте
                    </a>
                @endif

                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>
                    Назад
                </a>
            </div>
        </div>

        <form method="POST"
              action="{{ route('admin.articles.update', $article->id) }}"
              class="admin-form"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-lg-8">

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Заголовок статьи
                        </label>

                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $article->title) }}">

                        @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">
                            URL-адрес
                        </label>

                        <input type="text"
                               id="slug"
                               name="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $article->slug) }}">

                        @error('slug')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">
                            Текст статьи
                        </label>

                        <textarea id="content"
                                  name="content"
                                  rows="12"
                                  class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>

                        @error('content')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="admin-side-box">

                        <div class="admin-current-image mb-3">

                            @if($article->image)
                                <img src="{{ asset('public/img/' . $article->image) }}" alt="{{ $article->title }}">
                            @else
                                <div class="admin-current-image-placeholder">
                                    <i class="bi bi-journal-text"></i>
                                </div>
                            @endif

                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">
                                Новая картинка
                            </label>

                            <input type="file"
                                   id="image"
                                   name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp">

                            <div class="form-text">
                                Если выбрать новую картинку, старая будет заменена. Файл сохранится в public/img.
                            </div>

                            @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="published_at" class="form-label">
                                Дата публикации
                            </label>

                            <input type="datetime-local"
                                   id="published_at"
                                   name="published_at"
                                   class="form-control @error('published_at') is-invalid @enderror"
                                   value="{{ old('published_at', $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('Y-m-d\TH:i') : '') }}">

                            @error('published_at')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="is_published"
                                   name="is_published"
                                   value="1"
                                {{ old('is_published', $article->is_published) ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_published">
                                Опубликовать статью
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-save me-1"></i>
                            Сохранить изменения
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection
