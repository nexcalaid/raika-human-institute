<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendMessageRequest;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount('enrollments')->latest()->paginate(15);
        $messages = Message::with(['sender', 'receiver'])
            ->latest()
            ->take(30)
            ->get();

        return view('admin.data_user', compact('users', 'messages'));
    }

    public function replyMessage(SendMessageRequest $request): RedirectResponse
    {
        Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $request->receiver_id,
            'body' => $request->body,
            'is_read' => false,
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }
}
