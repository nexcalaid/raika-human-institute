<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\CommunityPost;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        $courses = Course::where('is_active', true)->latest()->take(3)->get();
        $articles = Article::where('status', 'published')->latest('published_at')->take(2)->get();
        $memberCount = \App\Models\User::where('role', 'member')->count();
        $weeklyPostCount = CommunityPost::where('created_at', '>=', now()->subWeek())->count();

        return view('public.beranda', compact('courses', 'articles', 'memberCount', 'weeklyPostCount'));
    }

    public function akademi(Request $request): View
    {
        $query = Course::where('is_active', true);

        if ($request->filled('type') && in_array($request->type, ['permanen', 'bulanan'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category') && in_array($request->category, ['kesadaran', 'afirmasi', 'relasi'], true)) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('instructor_name', 'like', "%{$search}%");
            });
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $courses = $query->paginate(12)->withQueryString();

        return view('public.akademi', compact('courses'));
    }

    public function detailKelas(?string $slug = null): View
    {
        $course = $slug
            ? Course::with('modules')->where('slug', $slug)->where('is_active', true)->firstOrFail()
            : Course::with('modules')->where('is_active', true)->firstOrFail();

        $relatedCourses = Course::where('is_active', true)
            ->where('id', '!=', $course->id)
            ->take(3)
            ->get();

        return view('public.detail_kelas', compact('course', 'relatedCourses'));
    }

    public function berita(Request $request): View
    {
        $query = Article::with('author')->where('status', 'published');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $featured = Article::where('status', 'published')->where('is_featured', true)->latest('published_at')->first();
        $articles = $query->latest('published_at')->paginate(9)->withQueryString();

        return view('public.berita', compact('articles', 'featured'));
    }

    public function detailBerita(?string $slug = null): View
    {
        $article = $slug
            ? Article::with(['author', 'comments.user', 'comments.replies.user'])
                ->where('slug', $slug)
                ->where('status', 'published')
                ->firstOrFail()
            : Article::with(['author', 'comments.user', 'comments.replies.user'])
                ->where('status', 'published')
                ->latest('published_at')
                ->firstOrFail();

        $relatedArticles = Article::where('status', 'published')
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.detail_berita', compact('article', 'relatedArticles'));
    }

    public function tentangKami(): View
    {
        return view('public.tentang_kami');
    }

    public function storeArticleComment(StoreCommentRequest $request, Article $article): RedirectResponse
    {
        ArticleComment::create([
            'article_id' => $article->id,
            'user_id' => $request->user()->id,
            'parent_id' => $request->parent_id,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Komentar Anda berhasil ditambahkan.');
    }
}
