<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\UserProgress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user) {
            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('student.dashboard');
        }

        return view('welcome');
    }

    /**
     * Display the dashboard.
     */
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $userName = $user?->name ?? 'Apprenant';
        $courses = Course::query()->withCount(['lessons', 'quizzes'])->latest()->get();
        $publishedCourses = $courses->where('status', 'publie');
        $sourceCourses = $publishedCourses->isNotEmpty() ? $publishedCourses->values() : $courses->values();

        $progressMap = UserProgress::query()
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('course_id');

        $accents = [
            'linear-gradient(135deg, #0f766e 0%, #14b8a6 100%)',
            'linear-gradient(135deg, #c44900 0%, #f59e0b 100%)',
            'linear-gradient(135deg, #1d4ed8 0%, #60a5fa 100%)',
            'linear-gradient(135deg, #6d28d9 0%, #a78bfa 100%)',
        ];

        $trackedCourses = $sourceCourses
            ->filter(fn ($course) => $progressMap->has($course->id))
            ->map(function ($course, $index) use ($progressMap, $accents) {
                $progress = $progressMap->get($course->id);
                $totalPages = max(1, (int) $course->lessons_count);
                $currentPage = min($totalPages, max(1, (int) $progress->last_page));

                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'progress' => (int) $progress->progress,
                    'lessons' => max(0, $totalPages - $currentPage) . ' lecon(s) restante(s)',
                    'currentPage' => $currentPage,
                    'totalPages' => $totalPages,
                    'accent' => $accents[$index % count($accents)],
                    'completed' => (bool) $progress->completed,
                ];
            })
            ->values();

        $completedCourses = $trackedCourses
            ->filter(fn ($course) => $course['completed'])
            ->map(function ($course) {
                return [
                    'id' => $course['id'],
                    'title' => $course['title'],
                    'detail' => 'Progression validee a 100%.',
                ];
            })
            ->values();

        $catalogCourses = $sourceCourses->map(function ($course) {
            return [
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description ?: 'Ce cours est disponible dans le catalogue apprenant.',
                'tag' => $course->status === 'publie' ? 'Publie' : 'Brouillon',
                'icon' => $course->quizzes_count > 0 ? 'fa-list-check' : 'fa-book-open',
            ];
        })->values();

        $completedCount = $completedCourses->count();
        $trackedCount = $trackedCourses->count();

        return view('two', [
            'userName' => $userName,
            'today' => now()->locale('fr')->translatedFormat('d F Y'),
            'stats' => [
                ['label' => 'Total plateforme', 'value' => $sourceCourses->count(), 'icon' => 'fa-layer-group', 'tone' => 'blue'],
                ['label' => 'Cours termines', 'value' => $completedCount, 'icon' => 'fa-circle-check', 'tone' => 'green'],
                ['label' => 'Cours en cours', 'value' => max(0, $trackedCount - $completedCount), 'icon' => 'fa-chart-line', 'tone' => 'orange'],
            ],
            'trackedCourses' => $trackedCourses,
            'completedCourses' => $completedCourses,
            'catalogCourses' => $catalogCourses,
        ]);
    }
}
