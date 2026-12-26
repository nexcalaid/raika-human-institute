<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Models\Article;
use App\Models\CommunityPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function komunitas(): View
    {
        $posts = CommunityPost::with('user')->withCount('allComments')->latest()->paginate(15);

        return view('admin.komunitas', compact('posts'));
    }

    public function berita(): View
    {
        $articles = Article::with('author')->latest()->paginate(15);

        return view('admin.berita', compact('articles'));
    }

    public function createArticle(): View
    {
        return view('admin.berita_form', ['article' => null]);
    }

    public function storeArticle(StoreArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(4));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        if ($request->hasFile('thumbnail')) {
            $request->validate(['thumbnail' => ['image', 'max:2048']]);
            if ($article->thumbnail && ! str_starts_with($article->thumbnail, 'http')) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        Article::create($data);

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil disimpan.');
    }

    public function editArticle(Article $article): View
    {
        return view('admin.berita_form', compact('article'));
    }

    public function updateArticle(StoreArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        if ($data['status'] === 'published' && ! $article->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $request->validate(['thumbnail' => ['image', 'max:2048']]);
            if ($article->thumbnail && ! str_starts_with($article->thumbnail, 'http')) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $article->update($data);

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroyArticle(Article $article): RedirectResponse
    {
        if ($article->thumbnail && ! str_starts_with($article->thumbnail, 'http')) {
            Storage::disk('public')->delete($article->thumbnail);
        }
        $article->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    public function destroyPost(CommunityPost $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Postingan komunitas berhasil dihapus.');
    }

    public function toggleAnswered(CommunityPost $post): RedirectResponse
    {
        $post->update(['is_answered' => ! $post->is_answered]);

        return back()->with('success', 'Status postingan diperbarui.');
    }
}
