<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    // ─── PUBLIC ─────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Article::published()->latest('tanggal_terbit');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(9);

        return view('pages.artikel.index', compact('articles'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->published()->firstOrFail();
        $recent = Article::published()
            ->where('id', '!=', $article->id)
            ->latest('tanggal_terbit')
            ->take(3)
            ->get();

        return view('pages.artikel.show', compact('article', 'recent'));
    }

    // ─── DASHBOARD (Authenticated) ──────────────────────────────────────────────

    public function dashboard(Request $request)
    {
        $articles = Article::latest()->paginate(10);

        return view('dashboard.artikel.index', compact('articles'));
    }

    public function create()
    {
        return view('dashboard.artikel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sumber' => 'nullable|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'kategori' => 'required|string|max:100',
            'status' => 'required|in:draft,publish',
            'tanggal_terbit' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('articles', 'public');
        }

        if (empty($validated['tanggal_terbit']) && $validated['status'] === 'publish') {
            $validated['tanggal_terbit'] = now();
        }

        Article::create($validated);

        return redirect()->route('dashboard.artikel.index')->with('success', 'Artikel berhasil dibuat!');
    }

    public function edit(Article $article)
    {
        return view('dashboard.artikel.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sumber' => 'nullable|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'kategori' => 'required|string|max:100',
            'status' => 'required|in:draft,publish',
            'tanggal_terbit' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('articles', 'public');
        }

        if (empty($validated['tanggal_terbit']) && $validated['status'] === 'publish') {
            $validated['tanggal_terbit'] = now();
        }

        $article->update($validated);

        return redirect()->route('dashboard.artikel.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('dashboard.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
