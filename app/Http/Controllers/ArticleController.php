<?php
namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    // PUBLIC
    public function index() {
        $articles = Article::where('status', 'published')->orderBy('published_at', 'desc')->paginate(9);
        return view('articles.index', compact('articles'));
    }
    public function show($slug) {
        $article = Article::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('articles.detail', compact('article'));
    }

    // ADMIN
    public function indexAdmin() {
        $articles = Article::with('user')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }
    public function create() { return view('admin.articles.create'); }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'konten' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:draft,published'
        ]);
        $validated['slug'] = Str::slug($validated['judul']);
        $validated['user_id'] = Auth::id();
        if($validated['status'] === 'published') $validated['published_at'] = now();

        if($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/articles'), $filename);
            $validated['gambar'] = 'uploads/articles/'.$filename;
        }
        Article::create($validated);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil disimpan!');
    }

    public function edit($id) { return view('admin.articles.edit', ['article' => Article::findOrFail($id)]); }
    
    public function update(Request $request, $id) {
        $article = Article::findOrFail($id);
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'konten' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:draft,published'
        ]);
        $validated['slug'] = Str::slug($validated['judul']);
        if($validated['status'] === 'published' && !$article->published_at) $validated['published_at'] = now();

        if($request->hasFile('gambar')) {
            if($article->gambar && file_exists(public_path($article->gambar))) unlink(public_path($article->gambar));
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/articles'), $filename);
            $validated['gambar'] = 'uploads/articles/'.$filename;
        }
        $article->update($validated);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diupdate!');
    }

    public function destroy($id) {
        $article = Article::findOrFail($id);
        if($article->gambar && file_exists(public_path($article->gambar))) unlink(public_path($article->gambar));
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus!');
    }
}