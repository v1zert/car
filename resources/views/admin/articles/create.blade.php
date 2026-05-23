@extends('admin.layout')

@section('title', 'Добавить статью')

@section('page_title', 'Добавление статьи')

@section('content')

    <div class="admin-card">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-journal-plus"></i>
                Новая статья
            </h2>

            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Назад
            </a>
        </div>

        <form method="POST"
              action="{{ route('admin.articles.store') }}"
              class="admin-form"
              enctype="multipart/form-data">
            @csrf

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
                               value="{{ old('title') }}"
                               placeholder="Например: Как подготовить автомобиль к зиме">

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
                               value="{{ old('slug') }}"
                               placeholder="kak-podgotovit-avtomobil-k-zime">

                        <div class="form-text">
                            Можно оставить пустым — URL создастся автоматически.
                        </div>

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
                                  class="form-control @error('content') is-invalid @enderror"
                                  placeholder="Введите полезный текст статьи для клиентов автосервиса">{{ old('content') }}</textarea>

                        @error('content')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="admin-side-box">

                        <div class="mb-3">
                            <label for="image" class="form-label">
                                Картинка статьи
                            </label>

                            <input type="file"
                                   id="image"
                                   name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp">

                            <div class="form-text">
                                Картинка сохранится в папку public/img. Допустимые форматы: jpg, jpeg, png, webp.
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
                                   value="{{ old('published_at') }}">

                            <div class="form-text">
                                Можно оставить пустым.
                            </div>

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
                                {{ old('is_published', 1) ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_published">
                                Опубликовать статью
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-save me-1"></i>
                            Сохранить статью
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection
