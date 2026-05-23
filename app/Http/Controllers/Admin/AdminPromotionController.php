<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminPromotionController extends Controller
{
    private function uploadImage(Request $request, $oldImage = null)
    {
        if (!$request->hasFile('image')) {
            return $oldImage;
        }

        $file = $request->file('image');

        $imageName = 'promotion-' . time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();

        $path = public_path('img');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $file->move($path, $imageName);

        if ($oldImage && File::exists(public_path('img/' . $oldImage))) {
            File::delete(public_path('img/' . $oldImage));
        }

        return $imageName;
    }

    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = DB::table('promotions')
            ->leftJoin('users', 'promotions.created_by', '=', 'users.id')
            ->select(
                'promotions.*',
                'users.name as creator_name'
            );

        if ($status === 'active') {
            $query->where('promotions.is_active', 1);
        }

        if ($status === 'inactive') {
            $query->where('promotions.is_active', 0);
        }

        if ($status === 'current') {
            $query->where('promotions.is_active', 1)
                ->where('promotions.start_date', '<=', now()->toDateString())
                ->where(function ($q) {
                    $q->whereNull('promotions.end_date')
                        ->orWhere('promotions.end_date', '>=', now()->toDateString());
                });
        }

        if ($status === 'expired') {
            $query->whereNotNull('promotions.end_date')
                ->where('promotions.end_date', '<', now()->toDateString());
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('promotions.title', 'like', '%' . $search . '%')
                    ->orWhere('promotions.description', 'like', '%' . $search . '%');
            });
        }

        $promotions = $query
            ->orderByDesc('promotions.created_at')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'all' => DB::table('promotions')->count(),

            'active' => DB::table('promotions')
                ->where('is_active', 1)
                ->count(),

            'inactive' => DB::table('promotions')
                ->where('is_active', 0)
                ->count(),

            'current' => DB::table('promotions')
                ->where('is_active', 1)
                ->where('start_date', '<=', now()->toDateString())
                ->where(function ($q) {
                    $q->whereNull('end_date')
                        ->orWhere('end_date', '>=', now()->toDateString());
                })
                ->count(),

            'expired' => DB::table('promotions')
                ->whereNotNull('end_date')
                ->where('end_date', '<', now()->toDateString())
                ->count(),
        ];

        return view('admin.promotions.index', [
            'promotions' => $promotions,
            'stats' => $stats,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Введите название акции.',
            'description.required' => 'Введите описание акции.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: jpg, jpeg, png, webp.',
            'image.max' => 'Размер изображения не должен превышать 2 МБ.',
            'start_date.required' => 'Укажите дату начала акции.',
            'start_date.date' => 'Введите корректную дату начала.',
            'end_date.date' => 'Введите корректную дату окончания.',
            'end_date.after_or_equal' => 'Дата окончания не может быть раньше даты начала.',
        ]);

        $imageName = $this->uploadImage($request);

        DB::table('promotions')->insert([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $imageName,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_by' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Акция успешно добавлена.');
    }

    public function edit($id)
    {
        $promotion = DB::table('promotions')
            ->where('id', $id)
            ->first();

        if (!$promotion) {
            abort(404);
        }

        return view('admin.promotions.edit', [
            'promotion' => $promotion,
        ]);
    }

    public function update(Request $request, $id)
    {
        $promotion = DB::table('promotions')
            ->where('id', $id)
            ->first();

        if (!$promotion) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Введите название акции.',
            'description.required' => 'Введите описание акции.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: jpg, jpeg, png, webp.',
            'image.max' => 'Размер изображения не должен превышать 2 МБ.',
            'start_date.required' => 'Укажите дату начала акции.',
            'start_date.date' => 'Введите корректную дату начала.',
            'end_date.date' => 'Введите корректную дату окончания.',
            'end_date.after_or_equal' => 'Дата окончания не может быть раньше даты начала.',
        ]);

        $imageName = $this->uploadImage($request, $promotion->image);

        DB::table('promotions')
            ->where('id', $id)
            ->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'image' => $imageName,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Акция успешно обновлена.');
    }

    public function toggle($id)
    {
        $promotion = DB::table('promotions')
            ->where('id', $id)
            ->first();

        if (!$promotion) {
            abort(404);
        }

        DB::table('promotions')
            ->where('id', $id)
            ->update([
                'is_active' => $promotion->is_active ? 0 : 1,
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Статус акции успешно изменён.');
    }

    public function destroy($id)
    {
        $promotion = DB::table('promotions')
            ->where('id', $id)
            ->first();

        if (!$promotion) {
            abort(404);
        }

        if ($promotion->image && File::exists(public_path('img/' . $promotion->image))) {
            File::delete(public_path('img/' . $promotion->image));
        }

        DB::table('promotions')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Акция успешно удалена.');
    }
}
