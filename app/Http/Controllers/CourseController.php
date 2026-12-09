<?php

namespace App\Http\Controllers;

use App\Enums\Difficulty;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->update($request->validate($this->rules($course)));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(?Course $course = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses')->ignore($course?->id),
            ],
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => [
                'required',
                Rule::enum(Difficulty::class),
            ],
            'is_active' => 'boolean',
        ];
    }

    public function search(Request $request): JsonResponse
    {
        if (! $request->has('search') && ! $request->has('query')) {
            $request->validate([
                'query' => ['required', 'string', 'max:255'],
            ]);
        }

        $searchTerm = trim((string) ($request->input('search', $request->input('query', ''))));

        $courses = Course::query()
            ->latest();

        if ($searchTerm !== '') {
            $courses->where('name', 'like', "%{$searchTerm}%");
        }

        if ($request->user()->role !== 'admin') {
            $courses->whereBelongsTo($request->user());
        }

        return response()->json($courses->get());
    }
}
