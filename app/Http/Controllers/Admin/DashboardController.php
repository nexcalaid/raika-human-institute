<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityPost;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMembers = User::where('role', 'member')->count();
        $activeEnrollments = Enrollment::where('status', 'active')->count();
        $totalRevenue = Transaction::where('status', 'success')->sum('net_amount');
        $totalCourses = Course::count();
        $recentTransactions = Transaction::with(['user', 'course'])->latest()->take(6)->get();
        $recentPosts = CommunityPost::with('user')->latest()->take(4)->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'activeEnrollments',
            'totalRevenue',
            'totalCourses',
            'recentTransactions',
            'recentPosts'
        ));
    }
}
