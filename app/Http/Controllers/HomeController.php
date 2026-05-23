<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings')
            ->pluck('value', 'key')
            ->toArray();

        $promotions = DB::table('promotions')
            ->where('is_active', 1)
            ->where('start_date', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now()->toDateString());
            })
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        $services = DB::table('services')
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $articles = DB::table('articles')
            ->where('is_published', 1)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        $reviews = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->select(
                'reviews.*',
                'users.name as user_name'
            )
            ->where('reviews.is_approved', 1)
            ->orderByDesc('reviews.created_at')
            ->limit(3)
            ->get();

        $stats = [
            'services_count' => DB::table('services')
                ->where('is_active', 1)
                ->count(),

            'reviews_count' => DB::table('reviews')
                ->where('is_approved', 1)
                ->count(),

            'completed_count' => DB::table('appointments')
                ->where('status', 'completed')
                ->count(),

            'average_rating' => round((float) DB::table('reviews')
                ->where('is_approved', 1)
                ->avg('rating'), 1),
        ];

        return view('home', [
            'settings' => $settings,
            'promotions' => $promotions,
            'services' => $services,
            'articles' => $articles,
            'reviews' => $reviews,
            'stats' => $stats,
        ]);
    }

    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'email.max' => 'Email не должен быть длиннее 255 символов.',
        ]);

        $exists = DB::table('subscribers')
            ->where('email', $validated['email'])
            ->exists();

        if ($exists) {
            return redirect()
                ->back()
                ->with('error', 'Вы уже подписаны на новости и акции.');
        }

        DB::table('subscribers')->insert([
            'email' => $validated['email'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Вы успешно подписались на новости и акции.');
    }
}
