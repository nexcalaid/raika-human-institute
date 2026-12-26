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

    public function courses(Request $request): View
    {
        $user = $request->user();
        $enrollments = $user->enrollments()->with('course')->where('status', 'active')->latest()->get();
        $ownedCourseIds = $enrollments->pluck('course_id')->toArray();

        $otherCourses = \App\Models\Course::where('is_active', true)
            ->whereNotIn('id', $ownedCourseIds)
            ->latest()
            ->get();

        return view('member.kelas_saya', compact('user', 'enrollments', 'otherCourses'));
    }

    public function subscriptions(Request $request): View
    {
        $user = $request->user();
        $subscriptions = $user->enrollments()
            ->with(['course', 'transaction'])
            ->where('access_type', 'bulanan')
            ->latest()
            ->get();

        $transactions = $user->transactions()
            ->with('course')
            ->whereHas('course', fn ($q) => $q->where('type', 'bulanan'))
            ->latest()
            ->get();

        return view('member.langganan_saya', compact('user', 'subscriptions', 'transactions'));
    }

    public function profil(Request $request): View
    {
        $user = $request->user();
        $transactions = $user->transactions()->with('course')->latest()->take(10)->get();

        return view('member.profil', compact('user', 'transactions'));
    }

    public function updateProfil(UpdateProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $request->validate(['avatar' => ['image', 'max:2048']]);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $request->user()->update($data);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui.');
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

    public function notifications(Request $request): View
    {
        $notifications = $request->user()->appNotifications()->latest()->paginate(20);

        return view('member.notifikasi', compact('notifications'));
    }

    public function markNotificationRead(Request $request, Notification $notification): RedirectResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->appNotifications()->where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
