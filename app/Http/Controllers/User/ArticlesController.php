<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Article;

class ArticlesController extends Controller
{
    // Menampilkan daftar artikel
    public function index()
    {
        $articles = Article::all(); // Mengambil semua artikel dari database
        return view('articles', compact('articles')); 
    }

    // Menampilkan detail artikel
    public function show(Article $article)
    {
        return view('articles.show', compact('article')); 
    }
}
