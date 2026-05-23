<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminServiceController extends Controller
{
    private function uploadImage(Request $request, $oldImage = null)
    {
        if (!$request->hasFile('image')) {
            return $oldImage;
        }

        $file = $request->file('image');

        $imageName = 'service-' . time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();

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

        $query = DB::table('services');

        if ($status === 'active') {
            $query->where('is_active', 1);
        }

        if ($status === 'inactive') {
            $query->where('is_active', 0);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }

        $services = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'all' => DB::table('services')->count(),

            'active' => DB::table('services')
                ->where('is_active', 1)
                ->count(),

            'inactive' => DB::table('services')
                ->where('is_active', 0)
                ->count(),

            'appointments' => DB::table('appointments')->count(),
        ];

        return view('admin.services.index', [
            'services' => $services,
            'stats' => $stats,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:services,slug'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Введите название услуги.',
            'description.required' => 'Введите описание услуги.',
            'price.required' => 'Введите стоимость услуги.',
            'price.numeric' => 'Стоимость должна быть числом.',
            'price.min' => 'Стоимость не может быть отрицательной.',
            'slug.unique' => 'Такой URL уже используется.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: jpg, jpeg, png, webp.',
            'image.max' => 'Размер изображения не должен превышать 2 МБ.',
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['title']);

        if (!$slug) {
            $slug = 'service-' . time();
        }

        $originalSlug = $slug;
        $counter = 1;

        while (DB::table('services')->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $imageName = $this->uploadImage($request);

        DB::table('services')->insert([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'image' => $imageName,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Услуга успешно добавлена.');
    }

    public function edit($id)
    {
        $service = DB::table('services')
            ->where('id', $id)
            ->first();

        if (!$service) {
            abort(404);
        }

        return view('admin.services.edit', [
            'service' => $service,
        ]);
    }

    public function update(Request $request, $id)
    {
        $service = DB::table('services')
            ->where('id', $id)
            ->first();

        if (!$service) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('services', 'slug')->ignore($id),
            ],

            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Введите название услуги.',
            'description.required' => 'Введите описание услуги.',
            'price.required' => 'Введите стоимость услуги.',
            'price.numeric' => 'Стоимость должна быть числом.',
            'price.min' => 'Стоимость не может быть отрицательной.',
            'slug.unique' => 'Такой URL уже используется.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: jpg, jpeg, png, webp.',
            'image.max' => 'Размер изображения не должен превышать 2 МБ.',
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['title']);

        if (!$slug) {
            $slug = 'service-' . $id;
        }

        $originalSlug = $slug;
        $counter = 1;

        while (
        DB::table('services')
            ->where('slug', $slug)
            ->where('id', '!=', $id)
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $imageName = $this->uploadImage($request, $service->image);

        DB::table('services')
            ->where('id', $id)
            ->update([
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'],
                'price' => $validated['price'],
                'image' => $imageName,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Услуга успешно обновлена.');
    }

    public function toggle($id)
    {
        $service = DB::table('services')
            ->where('id', $id)
            ->first();

        if (!$service) {
            abort(404);
        }

        DB::table('services')
            ->where('id', $id)
            ->update([
                'is_active' => $service->is_active ? 0 : 1,
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Статус услуги успешно изменён.');
    }

    public function destroy($id)
    {
        $service = DB::table('services')
            ->where('id', $id)
            ->first();

        if (!$service) {
            abort(404);
        }

        $hasAppointments = DB::table('appointments')
            ->where('service_id', $id)
            ->exists();

        if ($hasAppointments) {
            return redirect()
                ->back()
                ->with('error', 'Нельзя удалить услугу, по которой уже есть записи. Лучше отключите её.');
        }

        if ($service->image && File::exists(public_path('img/' . $service->image))) {
            File::delete(public_path('img/' . $service->image));
        }

        DB::table('services')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Услуга успешно удалена.');
    }
}
