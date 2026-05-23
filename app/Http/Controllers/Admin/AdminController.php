<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => DB::table('users')->count(),

            'services' => DB::table('services')->count(),

            'appointments' => DB::table('appointments')->count(),

            'pending_appointments' => DB::table('appointments')
                ->where('status', 'pending')
                ->count(),

            'articles' => DB::table('articles')->count(),

            'published_articles' => DB::table('articles')
                ->where('is_published', 1)
                ->count(),

            'pending_reviews' => DB::table('reviews')
                ->where('is_approved', 0)
                ->count(),

            'approved_reviews' => DB::table('reviews')
                ->where('is_approved', 1)
                ->count(),

            'subscribers' => DB::table('subscribers')->count(),

            'active_promotions' => DB::table('promotions')
                ->where('is_active', 1)
                ->count(),
        ];

        $latestAppointments = DB::table('appointments')
            ->join('users', 'appointments.user_id', '=', 'users.id')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->select(
                'appointments.*',
                'users.name as user_name',
                'users.phone as user_phone',
                'services.title as service_title'
            )
            ->orderByDesc('appointments.created_at')
            ->limit(5)
            ->get();

        $latestReviews = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->select(
                'reviews.*',
                'users.name as user_name'
            )
            ->orderByDesc('reviews.created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestAppointments' => $latestAppointments,
            'latestReviews' => $latestReviews,
        ]);
    }
}
