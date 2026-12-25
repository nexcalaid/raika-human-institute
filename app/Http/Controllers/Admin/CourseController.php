<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $permanenCourses = Course::where('type', 'permanen')->withCount('modules')->latest()->get();
        $bulananCourses = Course::where('type', 'bulanan')->withCount('modules')->latest()->get();
        $purchases = Transaction::with(['user', 'course'])->latest()->paginate(15, ['*'], 'purchases_page');
        $subscriptions = Enrollment::with(['user', 'course'])->where('access_type', 'bulanan')->latest()->paginate(15, ['*'], 'subs_page');

        return view('admin.kelola_akademi', compact(
            'permanenCourses',
            'bulananCourses',
            'purchases',
            'subscriptions'
        ));
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(4));
        $data['is_active'] = true;

        Course::create($data);

        return back()->with('success', 'Kelas baru berhasil ditambahkan.');
    }

    public function update(StoreCourseRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return back()->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}
