<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Models\Article;
use App\Models\CommunityPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(): View
    {
        $posts = CommunityPost::with('user')->withCount('allComments')->latest()->paginate(10, ['*'], 'posts_page');
        $articles = Article::with('author')->latest()->paginate(10, ['*'], 'articles_page');

        return view('admin.komunitas_berita', compact('posts', 'articles'));
    }

    public function storeArticle(StoreArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(4));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        Article::create($data);

        return back()->with('success', 'Artikel berhasil disimpan.');
    }

    public function destroyArticle(Article $article): RedirectResponse
    {
        $article->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    public function destroyPost(CommunityPost $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Postingan komunitas berhasil dihapus.');
    }
}
