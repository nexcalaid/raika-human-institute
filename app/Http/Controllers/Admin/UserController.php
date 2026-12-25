<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendMessageRequest;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount('enrollments');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, ['admin', 'member'], true)) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $members = User::where('role', 'member')->orderBy('name')->get();
        $messages = Message::with(['sender', 'receiver'])
            ->latest()
            ->take(30)
            ->get();

        return view('admin.data_user', compact('users', 'members', 'messages'));
    }

    public function replyMessage(SendMessageRequest $request): RedirectResponse
    {
        Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $request->receiver_id,
            'body' => $request->body,
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $request->receiver_id,
            'type' => 'message',
            'title' => 'Pesan Baru dari Admin',
            'body' => \Illuminate\Support\Str::limit($request->body, 100),
            'url' => route('pesan.member'),
            'is_read' => false,
        ]);

        return back()->with('success', 'Balasan dan notifikasi berhasil dikirim.');
    }
}
