@extends('admin.layout')

@section('title', 'Редактировать услугу')

@section('page_title', 'Редактирование услуги')

@section('content')

    <div class="admin-card">

        <div class="admin-card-header">
            <h2>
                <i class="bi bi-pencil-square"></i>
                {{ $service->title }}
            </h2>

            <div class="d-flex gap-2">
                <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-eye me-1"></i>
                    На сайте
                </a>

                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>
                    Назад
                </a>
            </div>
        </div>

        <form method="POST"
              action="{{ route('admin.services.update', $service->id) }}"
              class="admin-form"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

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
                               value="{{ old('title', $service->title) }}">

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
                               value="{{ old('slug', $service->slug) }}">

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
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>

                        @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="admin-side-box">

                        <div class="admin-current-image mb-3">

                            @if($service->image)
                                <img src="{{ asset('public/img/' . $service->image) }}" alt="{{ $service->title }}">
                            @else
                                <div class="admin-current-image-placeholder">
                                    <i class="bi bi-tools"></i>
                                </div>
                            @endif

                        </div>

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
                                   value="{{ old('price', $service->price) }}">

                            @error('price')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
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

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="is_active"
                                   name="is_active"
                                   value="1"
                                {{ old('is_active', $service->is_active) ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_active">
                                Показывать услугу на сайте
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
