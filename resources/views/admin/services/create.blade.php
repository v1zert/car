@extends('admin.layout')

@section('title', 'Добавить услугу')

@section('page_title', 'Добавление услуги')

@section('content')

    <div class="admin-card">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-plus-circle"></i>
                Новая услуга
            </h2>

            <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Назад
            </a>
        </div>

        <form method="POST"
              action="{{ route('admin.services.store') }}"
              class="admin-form"
              enctype="multipart/form-data">
            @csrf

            <div class="row g-4">

                <div class="col-lg-8">

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Название услуги
                        </label>

                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Например: Диагностика двигателя">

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
                               placeholder="diagnostika-dvigatelya">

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
                        <label for="description" class="form-label">
                            Описание
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="8"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Опишите услугу, что входит в работу и кому она подходит">{{ old('description') }}</textarea>

                        @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="admin-side-box">

                        <div class="mb-3">
                            <label for="price" class="form-label">
                                Стоимость
                            </label>

                            <input type="number"
                                   id="price"
                                   name="price"
                                   step="0.01"
                                   min="0"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price') }}"
                                   placeholder="2500">

                            @error('price')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">
                                Картинка услуги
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

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="is_active"
                                   name="is_active"
                                   value="1"
                                {{ old('is_active', 1) ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_active">
                                Показывать услугу на сайте
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-save me-1"></i>
                            Сохранить услугу
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection
