<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $enrollments = $user->enrollments()
            ->with('course')
            ->where('status', 'active')
            ->latest()
            ->get();

        $permanenEnrollments = $enrollments->where('access_type', 'permanen');
        $bulananEnrollments = $enrollments->where('access_type', 'bulanan');

        $notifications = $user->appNotifications()->latest()->take(5)->get();

        return view('member.dashboard', compact(
            'user',
            'enrollments',
            'permanenEnrollments',
            'bulananEnrollments',
            'notifications'
        ));
    }

    public function profil(Request $request): View
    {
        $user = $request->user();
        $transactions = $user->transactions()->with('course')->latest()->take(10)->get();

        return view('member.profil', compact('user', 'transactions'));
    }

    public function updateProfil(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function pesanNotifikasi(Request $request): View
    {
        $user = $request->user();
        $admin = User::where('role', 'admin')->first();

        $messages = Message::with(['sender', 'receiver'])
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                    ->orWhere('receiver_id', $user->id);
            })
            ->orderBy('created_at')
            ->get();

        Message::where('receiver_id', $user->id)->where('is_read', false)->update(['is_read' => true]);

        $notifications = $user->appNotifications()->latest()->paginate(15);

        return view('member.pesan_notifikasi', compact('user', 'admin', 'messages', 'notifications'));
    }

    public function sendMessage(SendMessageRequest $request): RedirectResponse
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $request->receiver_id ?? $admin->id,
            'body' => $request->body,
            'is_read' => false,
        ]);

        return back()->with('success', 'Pesan Anda telah dikirim ke Admin.');
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->appNotifications()->where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
