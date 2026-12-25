<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\StoreCommunityPostRequest;
use App\Models\CommunityComment;
use App\Models\CommunityLike;
use App\Models\CommunityPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(Request $request): View
    {
        $query = CommunityPost::with('user')->withCount('allComments');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest()->paginate(10)->withQueryString();

        return view('public.komunitas', compact('posts'));
    }

    public function store(StoreCommunityPostRequest $request): RedirectResponse
    {
        $post = CommunityPost::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'category' => $request->category,
            'body' => $request->body,
        ]);

        return redirect()->route('detail.postingan', $post->id)
            ->with('success', 'Postingan Anda berhasil diterbitkan di komunitas.');
    }

    public function show(?int $id = null): View
    {
        $post = $id
            ? CommunityPost::with(['user', 'comments.user', 'comments.replies.user'])->findOrFail($id)
            : CommunityPost::with(['user', 'comments.user', 'comments.replies.user'])->latest()->firstOrFail();

        $hasLiked = auth()->check()
            ? CommunityLike::where('post_id', $post->id)->where('user_id', auth()->id())->exists()
            : false;

        return view('public.detail_postingan', compact('post', 'hasLiked'));
    }

    public function storeComment(StoreCommentRequest $request, CommunityPost $post): RedirectResponse
    {
        CommunityComment::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'parent_id' => $request->parent_id,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function toggleLike(Request $request, CommunityPost $post): RedirectResponse
    {
        $existing = CommunityLike::where('post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $post->decrement('likes_count');
        } else {
            CommunityLike::create([
                'post_id' => $post->id,
                'user_id' => $request->user()->id,
            ]);
            $post->increment('likes_count');
        }

        return back();
    }

    public function markAnswered(Request $request, CommunityPost $post): RedirectResponse
    {
        if ($request->user()->id !== $post->user_id && $request->user()->role !== 'admin') {
            abort(403);
        }

        $post->update(['is_answered' => ! $post->is_answered]);

        return back()->with('success', 'Status pertanyaan diperbarui.');
    }
}
