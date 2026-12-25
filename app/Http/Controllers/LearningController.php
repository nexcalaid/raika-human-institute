<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Enrollment;
use App\Models\ModuleProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function show(Request $request, ?string $slug = null): View
    {
        $user = $request->user();

        $course = $slug
            ? Course::with('modules')->where('slug', $slug)->firstOrFail()
            : Course::with('modules')->whereHas('enrollments', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('status', 'active');
            })->firstOrFail();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (! $enrollment || ! $enrollment->isAccessible()) {
            abort(403, 'Anda belum memiliki akses aktif untuk kelas ini.');
        }

        $completedModuleIds = ModuleProgress::where('user_id', $user->id)
            ->whereIn('course_module_id', $course->modules->pluck('id'))
            ->where('is_completed', true)
            ->pluck('course_module_id')
            ->toArray();

        $activeModuleId = (int) $request->query('modul', $course->modules->first()?->id);
        $activeModule = $course->modules->firstWhere('id', $activeModuleId) ?? $course->modules->first();

        return view('member.detail_pembelajaran', compact(
            'course',
            'enrollment',
            'completedModuleIds',
            'activeModule'
        ));
    }

    public function completeModule(Request $request, CourseModule $module): RedirectResponse
    {
        $user = $request->user();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $module->course_id)
            ->first();

        if (! $enrollment || ! $enrollment->isAccessible()) {
            abort(403);
        }

        ModuleProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'course_module_id' => $module->id,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        $totalModules = $module->course->modules()->count();
        $completedCount = ModuleProgress::where('user_id', $user->id)
            ->whereIn('course_module_id', $module->course->modules()->pluck('id'))
            ->where('is_completed', true)
            ->count();

        $progress = $totalModules > 0 ? (int) round(($completedCount / $totalModules) * 100) : 0;
        $enrollment->update(['progress_percent' => min(100, $progress)]);

        return back()->with('success', 'Modul ditandai selesai.');
    }
}
