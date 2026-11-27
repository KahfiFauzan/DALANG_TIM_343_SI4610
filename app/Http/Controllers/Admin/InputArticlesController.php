<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;

class InputArticlesController extends Controller
{
    // Menampilkan daftar artikel
    public function index()
    {
        $articles = Article::all();
        return view('Admin.inputarticles', compact('articles'));
    }

    // Menampilkan form untuk membuat artikel baru
    public function create()
    {
        return view('Admin.articles.create');
    }

    // Menyimpan artikel baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('images', 'public');
        } else {
            $gambarPath = null;
        }

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('admin.inputarticles')->with('success', 'Artikel berhasil dibuat.');
    }

    // Menampilkan form untuk mengedit artikel
    public function edit(Article $article)
    {
        return view('Admin.articles.edit', compact('article'));
    }

    // Memperbarui artikel yang ada
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($article->gambar) {
                Storage::disk('public')->delete($article->gambar);
            }
            $gambarPath = $request->file('gambar')->store('images', 'public');
            $article->gambar = $gambarPath;
        }

        $article->update([
            'title' => $request->title,
            'content' => $request->content,
            'gambar' => $article->gambar,
        ]);

        return redirect()->route('admin.inputarticles')->with('success', 'Artikel berhasil diperbarui.');
    }

    // Menghapus artikel
    public function destroy(Article $article)
    {
        if ($article->gambar) {
            Storage::disk('public')->delete($article->gambar);
        }

        $article->delete();

        return redirect()->route('admin.inputarticles')->with('success', 'Artikel berhasil dihapus.');

    }
}
