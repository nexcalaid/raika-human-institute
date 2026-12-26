<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendMessageRequest;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $admin = $request->user();
        $search = $request->query('q');

        $membersQuery = User::where('role', 'member')
            ->where(function ($q) use ($admin) {
                $q->whereHas('sentMessages', fn ($m) => $m->where('receiver_id', $admin->id))
                    ->orWhereHas('receivedMessages', fn ($m) => $m->where('sender_id', $admin->id));
            });

        if ($search) {
            $membersQuery->where('name', 'like', "%{$search}%");
        }

        $contacts = $membersQuery->get()->map(function ($member) use ($admin) {
            $lastMessage = Message::where(function ($q) use ($member, $admin) {
                $q->where('sender_id', $member->id)->where('receiver_id', $admin->id);
            })->orWhere(function ($q) use ($member, $admin) {
                $q->where('sender_id', $admin->id)->where('receiver_id', $member->id);
            })->latest()->first();

            $unreadCount = Message::where('sender_id', $member->id)
                ->where('receiver_id', $admin->id)
                ->where('is_read', false)
                ->count();

            $member->last_message = $lastMessage;
            $member->unread_count = $unreadCount;

            return $member;
        })->sortByDesc(fn ($m) => $m->last_message?->created_at)->values();

        $activeMemberId = (int) $request->query('member_id', $contacts->first()?->id);
        $activeMember = $activeMemberId ? User::where('role', 'member')->find($activeMemberId) : null;

        $messages = collect();
        if ($activeMember) {
            Message::where('sender_id', $activeMember->id)
                ->where('receiver_id', $admin->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            $messages = Message::where(function ($q) use ($activeMember, $admin) {
                $q->where('sender_id', $activeMember->id)->where('receiver_id', $admin->id);
            })->orWhere(function ($q) use ($activeMember, $admin) {
                $q->where('sender_id', $admin->id)->where('receiver_id', $activeMember->id);
            })->orderBy('created_at')->get();
        }

        return view('admin.pesan', compact('contacts', 'activeMember', 'messages', 'admin'));
    }

    public function store(SendMessageRequest $request): RedirectResponse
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
            'body' => Str::limit($request->body, 100),
            'url' => route('pesan.member'),
            'is_read' => false,
        ]);

        return redirect()->route('admin.messages.index', ['member_id' => $request->receiver_id])
            ->with('success', 'Pesan terkirim.');
    }
}
