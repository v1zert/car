@extends('admin.layout')

@section('title', 'Добавить акцию')

@section('page_title', 'Добавление акции')

@section('content')

    <div class="admin-card">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-plus-circle"></i>
                Новая акция
            </h2>

            <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Назад
            </a>
        </div>

        <form method="POST"
              action="{{ route('admin.promotions.store') }}"
              class="admin-form"
              enctype="multipart/form-data">
            @csrf

            <div class="row g-4">

                <div class="col-lg-8">

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Название акции
                        </label>

                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Например: Скидка 15% на диагностику">

                        @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Описание акции
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="10"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Опишите условия акции">{{ old('description') }}</textarea>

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
                            <label for="image" class="form-label">
                                Картинка акции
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
                            <label for="start_date" class="form-label">
                                Дата начала
                            </label>

                            <input type="date"
                                   id="start_date"
                                   name="start_date"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date', date('Y-m-d')) }}">

                            @error('start_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="end_date" class="form-label">
                                Дата окончания
                            </label>

                            <input type="date"
                                   id="end_date"
                                   name="end_date"
                                   class="form-control @error('end_date') is-invalid @enderror"
                                   value="{{ old('end_date') }}">

                            <div class="form-text">
                                Можно оставить пустым.
                            </div>

                            @error('end_date')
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
                                Акция активна
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-save me-1"></i>
                            Сохранить акцию
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection
