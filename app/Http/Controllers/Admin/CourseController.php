<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Enrollment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function permanen(): View
    {
        $courses = Course::where('type', 'permanen')->withCount('modules')->latest()->paginate(15);

        return view('admin.akademi_permanen', compact('courses'));
    }

    public function bulanan(): View
    {
        $courses = Course::where('type', 'bulanan')->withCount('modules')->latest()->paginate(15);

        return view('admin.akademi_berlangganan', compact('courses'));
    }

    public function purchases(): View
    {
        $purchases = Transaction::with(['user', 'course'])
            ->whereHas('course', fn ($q) => $q->where('type', 'permanen'))
            ->latest()
            ->paginate(20);

        return view('admin.akademi_pembelian', compact('purchases'));
    }

    public function subscriptions(): View
    {
        $subscriptions = Enrollment::with(['user', 'course', 'transaction'])
            ->where('access_type', 'bulanan')
            ->latest()
            ->paginate(20);

        return view('admin.akademi_langganan', compact('subscriptions'));
    }

    public function create(Request $request): View
    {
        $defaultType = $request->query('type', 'permanen');

        return view('admin.akademi_form', ['course' => null, 'defaultType' => $defaultType]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(4));
        $data['instructor_bio'] = $request->input('instructor_bio');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('thumbnail')) {
            $request->validate(['thumbnail' => ['image', 'max:2048']]);
            if ($course->thumbnail && ! str_starts_with($course->thumbnail, 'http')) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('courses', 'public');
        }

        $course = Course::create($data);

        $route = $course->type === 'bulanan' ? 'admin.akademi.bulanan' : 'admin.akademi.permanen';

        return redirect()->route($route)->with('success', 'Kelas baru berhasil ditambahkan.');
    }

    public function edit(Course $course): View
    {
        return view('admin.akademi_form', compact('course'));
    }

    public function update(StoreCourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $data['instructor_bio'] = $request->input('instructor_bio');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('thumbnail')) {
            $request->validate(['thumbnail' => ['image', 'max:2048']]);
            if ($course->thumbnail && ! str_starts_with($course->thumbnail, 'http')) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('courses', 'public');
        }

        $course->update($data);

        $route = $course->type === 'bulanan' ? 'admin.akademi.bulanan' : 'admin.akademi.permanen';

        return redirect()->route($route)->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->thumbnail && ! str_starts_with($course->thumbnail, 'http')) {
            Storage::disk('public')->delete($course->thumbnail);
        }
        $course->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    // --- Modul Kelas ---
    public function modules(Course $course): View
    {
        $modules = $course->modules()->orderBy('order_index')->get();

        return view('admin.akademi_modul', compact('course', 'modules'));
    }

    public function createModule(Course $course): View
    {
        $nextOrder = ($course->modules()->max('order_index') ?? 0) + 1;

        return view('admin.akademi_modul_form', ['course' => $course, 'module' => null, 'nextOrder' => $nextOrder]);
    }

    public function storeModule(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content_type' => ['required', 'in:video,audio,pdf'],
            'media_url' => ['nullable', 'string', 'max:1000'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
            'order_index' => ['required', 'integer', 'min:1'],
        ]);

        $course->modules()->create($validated);

        return redirect()->route('admin.akademi.modul', $course)->with('success', 'Modul berhasil ditambahkan.');
    }

    public function editModule(Course $course, CourseModule $module): View
    {
        return view('admin.akademi_modul_form', compact('course', 'module'));
    }

    public function updateModule(Request $request, Course $course, CourseModule $module): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content_type' => ['required', 'in:video,audio,pdf'],
            'media_url' => ['nullable', 'string', 'max:1000'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
            'order_index' => ['required', 'integer', 'min:1'],
        ]);

        $module->update($validated);

        return redirect()->route('admin.akademi.modul', $course)->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroyModule(Course $course, CourseModule $module): RedirectResponse
    {
        $module->delete();

        return back()->with('success', 'Modul berhasil dihapus.');
    }
}
