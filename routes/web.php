<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ReviewController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminPromotionController;

Auth::routes();

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::post('/subscribe', [HomeController::class, 'subscribe'])
    ->name('subscribe');

Route::view('/about', 'about')
    ->name('about');

Route::view('/contacts', 'contacts')
    ->name('contacts');

Route::get('/services', [ServiceController::class, 'index'])
    ->name('services.index');

Route::get('/services/{slug}', [ServiceController::class, 'show'])
    ->name('services.show');

Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');

Route::get('/articles/{slug}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/reviews', [ReviewController::class, 'index'])
    ->name('reviews.index');

Route::post('/reviews', [ReviewController::class, 'store'])
    ->middleware('auth')
    ->name('reviews.store');

/*
|--------------------------------------------------------------------------
| Личный кабинет и запись
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/appointments/create', [AppointmentController::class, 'create'])
        ->name('appointments.create');

    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    Route::get('/appointments/history', [AppointmentController::class, 'history'])
        ->name('appointments.history');

    Route::delete('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])
        ->name('appointments.cancel')
        ->whereNumber('id');
});

/*
|--------------------------------------------------------------------------
| Админ-панель
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Записи
        |--------------------------------------------------------------------------
        */

        Route::get('/appointments', [AdminAppointmentController::class, 'index'])
            ->name('appointments.index');

        Route::patch('/appointments/{id}/status', [AdminAppointmentController::class, 'updateStatus'])
            ->name('appointments.updateStatus')
            ->whereNumber('id');

        /*
        |--------------------------------------------------------------------------
        | Отзывы
        |--------------------------------------------------------------------------
        */

        Route::get('/reviews', [AdminReviewController::class, 'index'])
            ->name('reviews.index');

        Route::patch('/reviews/{id}/approve', [AdminReviewController::class, 'approve'])
            ->name('reviews.approve')
            ->whereNumber('id');

        Route::patch('/reviews/{id}/moderate', [AdminReviewController::class, 'moderate'])
            ->name('reviews.moderate')
            ->whereNumber('id');

        Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])
            ->name('reviews.destroy')
            ->whereNumber('id');

        /*
        |--------------------------------------------------------------------------
        | Услуги
        |--------------------------------------------------------------------------
        */

        Route::get('/services', [AdminServiceController::class, 'index'])
            ->name('services.index');

        Route::get('/services/create', [AdminServiceController::class, 'create'])
            ->name('services.create');

        Route::post('/services', [AdminServiceController::class, 'store'])
            ->name('services.store');

        Route::get('/services/{id}/edit', [AdminServiceController::class, 'edit'])
            ->name('services.edit')
            ->whereNumber('id');

        Route::put('/services/{id}', [AdminServiceController::class, 'update'])
            ->name('services.update')
            ->whereNumber('id');

        Route::patch('/services/{id}/toggle', [AdminServiceController::class, 'toggle'])
            ->name('services.toggle')
            ->whereNumber('id');

        Route::delete('/services/{id}', [AdminServiceController::class, 'destroy'])
            ->name('services.destroy')
            ->whereNumber('id');

        /*
        |--------------------------------------------------------------------------
        | Статьи
        |--------------------------------------------------------------------------
        */

        Route::get('/articles', [AdminArticleController::class, 'index'])
            ->name('articles.index');

        Route::get('/articles/create', [AdminArticleController::class, 'create'])
            ->name('articles.create');

        Route::post('/articles', [AdminArticleController::class, 'store'])
            ->name('articles.store');

        Route::get('/articles/{id}/edit', [AdminArticleController::class, 'edit'])
            ->name('articles.edit')
            ->whereNumber('id');

        Route::put('/articles/{id}', [AdminArticleController::class, 'update'])
            ->name('articles.update')
            ->whereNumber('id');

        Route::patch('/articles/{id}/toggle', [AdminArticleController::class, 'toggle'])
            ->name('articles.toggle')
            ->whereNumber('id');

        Route::delete('/articles/{id}', [AdminArticleController::class, 'destroy'])
            ->name('articles.destroy')
            ->whereNumber('id');

        /*
        |--------------------------------------------------------------------------
        | Акции
        |--------------------------------------------------------------------------
        */

        Route::get('/promotions', [AdminPromotionController::class, 'index'])
            ->name('promotions.index');

        Route::get('/promotions/create', [AdminPromotionController::class, 'create'])
            ->name('promotions.create');

        Route::post('/promotions', [AdminPromotionController::class, 'store'])
            ->name('promotions.store');

        Route::get('/promotions/{id}/edit', [AdminPromotionController::class, 'edit'])
            ->name('promotions.edit')
            ->whereNumber('id');

        Route::put('/promotions/{id}', [AdminPromotionController::class, 'update'])
            ->name('promotions.update')
            ->whereNumber('id');

        Route::patch('/promotions/{id}/toggle', [AdminPromotionController::class, 'toggle'])
            ->name('promotions.toggle')
            ->whereNumber('id');

        Route::delete('/promotions/{id}', [AdminPromotionController::class, 'destroy'])
            ->name('promotions.destroy')
            ->whereNumber('id');
    });
