<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = DB::table('articles')
            ->leftJoin('users', 'articles.author_id', '=', 'users.id')
            ->select(
                'articles.*',
                'users.name as author_name'
            )
            ->where('articles.is_published', 1)
            ->where(function ($query) {
                $query->whereNull('articles.published_at')
                    ->orWhere('articles.published_at', '<=', now());
            })
            ->orderByDesc('articles.published_at')
            ->orderByDesc('articles.created_at')
            ->paginate(6);

        return view('articles.index', [
            'articles' => $articles
        ]);
    }

    public function show($slug)
    {
        $article = DB::table('articles')
            ->leftJoin('users', 'articles.author_id', '=', 'users.id')
            ->select(
                'articles.*',
                'users.name as author_name'
            )
            ->where('articles.slug', $slug)
            ->where('articles.is_published', 1)
            ->where(function ($query) {
                $query->whereNull('articles.published_at')
                    ->orWhere('articles.published_at', '<=', now());
            })
            ->first();

        if (!$article) {
            abort(404);
        }

        return view('articles.show', [
            'article' => $article
        ]);
    }
}
