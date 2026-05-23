<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->select(
                'reviews.*',
                'users.name as user_name'
            )
            ->where('reviews.is_approved', 1)
            ->orderByDesc('reviews.created_at')
            ->paginate(9);

        $stats = [
            'count' => DB::table('reviews')
                ->where('is_approved', 1)
                ->count(),

            'average' => round((float) DB::table('reviews')
                ->where('is_approved', 1)
                ->avg('rating'), 1),

            'five_stars' => DB::table('reviews')
                ->where('is_approved', 1)
                ->where('rating', 5)
                ->count(),
        ];

        $myPendingReviewsCount = 0;

        if (Auth::check()) {
            $myPendingReviewsCount = DB::table('reviews')
                ->where('user_id', Auth::id())
                ->where('is_approved', 0)
                ->count();
        }

        return view('reviews.index', [
            'reviews' => $reviews,
            'stats' => $stats,
            'myPendingReviewsCount' => $myPendingReviewsCount,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'rating.required' => 'Выберите оценку.',
            'rating.integer' => 'Оценка должна быть числом.',
            'rating.min' => 'Минимальная оценка — 1.',
            'rating.max' => 'Максимальная оценка — 5.',
            'comment.required' => 'Введите текст отзыва.',
            'comment.min' => 'Отзыв должен быть не короче 10 символов.',
            'comment.max' => 'Отзыв не должен быть длиннее 2000 символов.',
        ]);

        DB::table('reviews')->insert([
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_approved' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('reviews.index')
            ->with('success', 'Спасибо за отзыв! Он появится на сайте после модерации.');
    }
}
