<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = DB::table('reviews')
            ->leftJoin('users', 'reviews.user_id', '=', 'users.id')
            ->select(
                'reviews.*',
                'users.name as user_name',
                'users.email as user_email'
            );

        if ($status === 'approved') {
            $query->where('reviews.is_approved', 1);
        }

        if ($status === 'pending') {
            $query->where('reviews.is_approved', 0);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', '%' . $search . '%')
                    ->orWhere('users.email', 'like', '%' . $search . '%')
                    ->orWhere('reviews.comment', 'like', '%' . $search . '%');
            });
        }

        $reviews = $query
            ->orderByDesc('reviews.created_at')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'all' => DB::table('reviews')->count(),

            'approved' => DB::table('reviews')
                ->where('is_approved', 1)
                ->count(),

            'pending' => DB::table('reviews')
                ->where('is_approved', 0)
                ->count(),

            'average_rating' => round((float) DB::table('reviews')
                ->where('is_approved', 1)
                ->avg('rating'), 1),
        ];

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'stats' => $stats,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function approve($id)
    {
        $review = DB::table('reviews')
            ->where('id', $id)
            ->first();

        if (!$review) {
            abort(404);
        }

        DB::table('reviews')
            ->where('id', $id)
            ->update([
                'is_approved' => 1,
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Отзыв успешно одобрен.');
    }

    public function moderate($id)
    {
        $review = DB::table('reviews')
            ->where('id', $id)
            ->first();

        if (!$review) {
            abort(404);
        }

        DB::table('reviews')
            ->where('id', $id)
            ->update([
                'is_approved' => 0,
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Отзыв возвращён на модерацию.');
    }

    public function destroy($id)
    {
        $review = DB::table('reviews')
            ->where('id', $id)
            ->first();

        if (!$review) {
            abort(404);
        }

        DB::table('reviews')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->back()
            ->with('success', 'Отзыв успешно удалён.');
    }
}
