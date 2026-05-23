<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class AdminArticleController extends Controller
{
    private function uploadImage(Request $request, $oldImage = null)
    {
        if (!$request->hasFile('image')) {
            return $oldImage;
        }

        $file = $request->file('image');

        $imageName = 'article-' . time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();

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

        $query = DB::table('articles')
            ->leftJoin('users', 'articles.author_id', '=', 'users.id')
            ->select(
                'articles.*',
                'users.name as author_name'
            );

        if ($status === 'published') {
            $query->where('articles.is_published', 1);
        }

        if ($status === 'hidden') {
            $query->where('articles.is_published', 0);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('articles.title', 'like', '%' . $search . '%')
                    ->orWhere('articles.slug', 'like', '%' . $search . '%')
                    ->orWhere('articles.content', 'like', '%' . $search . '%');
            });
        }

        $articles = $query
            ->orderByDesc('articles.created_at')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'all' => DB::table('articles')->count(),

            'published' => DB::table('articles')
                ->where('is_published', 1)
                ->count(),

            'hidden' => DB::table('articles')
                ->where('is_published', 0)
                ->count(),
        ];

        return view('admin.articles.index', [
            'articles' => $articles,
            'stats' => $stats,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:articles,slug'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Введите заголовок статьи.',
            'content.required' => 'Введите текст статьи.',
            'slug.unique' => 'Такой URL уже используется.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: jpg, jpeg, png, webp.',
            'image.max' => 'Размер изображения не должен превышать 2 МБ.',
            'published_at.date' => 'Введите корректную дату публикации.',
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['title']);

        if (!$slug) {
            $slug = 'article-' . time();
        }

        $originalSlug = $slug;
        $counter = 1;

        while (DB::table('articles')->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $publishedAt = null;

        if (!empty($validated['published_at'])) {
            $publishedAt = Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s');
        }

        $imageName = $this->uploadImage($request);

        DB::table('articles')->insert([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'],
            'image' => $imageName,
            'author_id' => Auth::id(),
            'published_at' => $publishedAt,
            'is_published' => $request->has('is_published') ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Статья успешно добавлена.');
    }

    public function edit($id)
    {
        $article = DB::table('articles')
            ->where('id', $id)
            ->first();

        if (!$article) {
            abort(404);
        }

        return view('admin.articles.edit', [
            'article' => $article,
        ]);
    }

    public function update(Request $request, $id)
    {
        $article = DB::table('articles')
            ->where('id', $id)
            ->first();

        if (!$article) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('articles', 'slug')->ignore($id),
            ],

            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Введите заголовок статьи.',
            'content.required' => 'Введите текст статьи.',
            'slug.unique' => 'Такой URL уже используется.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: jpg, jpeg, png, webp.',
            'image.max' => 'Размер изображения не должен превышать 2 МБ.',
            'published_at.date' => 'Введите корректную дату публикации.',
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['title']);

        if (!$slug) {
            $slug = 'article-' . $id;
        }

        $originalSlug = $slug;
        $counter = 1;

        while (
        DB::table('articles')
            ->where('slug', $slug)
            ->where('id', '!=', $id)
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $publishedAt = null;

        if (!empty($validated['published_at'])) {
            $publishedAt = Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s');
        }

        $imageName = $this->uploadImage($request, $article->image);

        DB::table('articles')
            ->where('id', $id)
            ->update([
                'title' => $validated['title'],
                'slug' => $slug,
                'content' => $validated['content'],
                'image' => $imageName,
                'published_at' => $publishedAt,
                'is_published' => $request->has('is_published') ? 1 : 0,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Статья успешно обновлена.');
    }

    public function toggle($id)
    {
        $article = DB::table('articles')
            ->where('id', $id)
            ->first();

        if (!$article) {
            abort(404);
        }

        DB::table('articles')
            ->where('id', $id)
            ->update([
                'is_published' => $article->is_published ? 0 : 1,
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Статус статьи успешно изменён.');
    }

    public function destroy($id)
    {
        $article = DB::table('articles')
            ->where('id', $id)
            ->first();

        if (!$article) {
            abort(404);
        }

        if ($article->image && File::exists(public_path('img/' . $article->image))) {
            File::delete(public_path('img/' . $article->image));
        }

        DB::table('articles')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Статья успешно удалена.');
    }
}
