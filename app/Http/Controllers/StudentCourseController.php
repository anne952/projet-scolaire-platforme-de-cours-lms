<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\UserProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentCourseController extends Controller
{
    public function show(Request $request, Course $course): View|RedirectResponse
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $lessons = $course->lessons()->orderBy('id')->get();

        $progress = UserProgress::firstOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ],
            [
                'progress' => 0,
                'pages_viewed' => 0,
                'last_page' => 1,
                'completed' => false,
                'quiz_passed' => false,
            ]
        );

        $this->syncProgress($progress, $course);

        $totalPages = $this->coursePageCount($lessons);
        $currentPage = $totalPages > 0 ? min(max(1, (int) $progress->last_page), $totalPages) : 0;
        $currentLesson = $totalPages > 0 ? $this->lessonForPage($lessons, $currentPage) : null;
        $currentLessonStartPage = $currentLesson ? $this->lessonStartPage($lessons, $currentLesson) : 0;
        $currentLessonPageCount = $currentLesson ? $this->lessonPageCount($currentLesson) : 0;
        $currentLessonPage = ($currentLesson && $currentPage > 0)
            ? min($currentLessonPageCount, max(1, $currentPage - $currentLessonStartPage + 1))
            : 0;
        $isCurrentLessonPdf = $currentLesson
            ? (($currentLesson->file_mime === 'application/pdf') || str_ends_with(strtolower((string) $currentLesson->file_path), '.pdf'))
            : false;

        return view('student.course-progress', [
            'course' => $course,
            'lessons' => $lessons,
            'currentLesson' => $currentLesson,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'progress' => $progress,
            'currentLessonStartPage' => $currentLessonStartPage,
            'currentLessonPageCount' => $currentLessonPageCount,
            'currentLessonPage' => $currentLessonPage,
            'isCurrentLessonPdf' => $isCurrentLessonPdf,
            'hasQuiz' => $course->quizzes()->where('is_active', true)->exists(),
        ]);
    }

    public function showLessonFile(Request $request, Course $course, Lesson $lesson)
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($lesson->course_id !== $course->id || ! $lesson->file_path || ! Storage::disk('public')->exists($lesson->file_path)) {
            abort(404);
        }

        $absolutePath = Storage::disk('public')->path($lesson->file_path);

        return response()->file($absolutePath, [
            'Content-Type' => $lesson->file_mime ?: 'application/octet-stream',
        ]);
    }

    public function next(Request $request, Course $course): RedirectResponse
    {
        return $this->moveToPage($request, $course, 1);
    }

    public function previous(Request $request, Course $course): RedirectResponse
    {
        return $this->moveToPage($request, $course, -1);
    }

    public function autoSavePage(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return response()->json(['message' => 'Action non autorisee pour le profil administrateur.'], 403);
        }

        $lessons = $course->lessons()->orderBy('id')->get();
        $totalPages = $this->coursePageCount($lessons);

        if ($totalPages === 0) {
            return response()->json(['message' => 'Ce cours n a pas encore de lecon.'], 422);
        }

        $validated = $request->validate([
            'page' => ['required', 'integer', 'min:1'],
        ]);

        $page = min($totalPages, (int) $validated['page']);

        $progress = UserProgress::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['progress' => 0, 'pages_viewed' => 0, 'last_page' => 1, 'completed' => false, 'quiz_passed' => false]
        );

        $progress->last_page = $page;
        $progress->pages_viewed = max((int) $progress->pages_viewed, $page);
        $this->syncProgress($progress, $course);

        return response()->json([
            'last_page' => (int) $progress->last_page,
            'pages_viewed' => (int) $progress->pages_viewed,
            'progress' => (int) $progress->progress,
            'completed' => (bool) $progress->completed,
            'total_pages' => $totalPages,
        ]);
    }

    public function markQuizPassed(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $progress = UserProgress::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['progress' => 0, 'pages_viewed' => 0, 'last_page' => 1, 'completed' => false, 'quiz_passed' => false]
        );

        $totalPages = $this->coursePageCount($course->lessons()->orderBy('id')->get());

        if ($progress->pages_viewed < $totalPages) {
            return redirect()->route('student.courses.progress', $course)->with('success', 'Terminez d abord toutes les pages du cours.');
        }

        $progress->quiz_passed = true;
        $this->syncProgress($progress, $course);

        return redirect()->route('student.courses.progress', $course)->with('success', 'Quiz valide. Cours termine a 100%.');
    }

    private function moveToPage(Request $request, Course $course, int $step): RedirectResponse
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $lessons = $course->lessons()->orderBy('id')->get();
        $totalPages = $this->coursePageCount($lessons);

        if ($totalPages === 0) {
            return redirect()->route('student.courses.progress', $course)->with('success', 'Ce cours n a pas encore de lecon.');
        }

        $progress = UserProgress::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['progress' => 0, 'pages_viewed' => 0, 'last_page' => 1, 'completed' => false, 'quiz_passed' => false]
        );

        $currentPage = min(max(1, (int) $progress->last_page), $totalPages);

        if ($step > 0) {
            $progress->pages_viewed = max((int) $progress->pages_viewed, $currentPage);
            $progress->last_page = min($totalPages, $currentPage + 1);
        } else {
            $progress->last_page = max(1, $currentPage - 1);
        }

        $this->syncProgress($progress, $course);

        return redirect()->route('student.courses.progress', $course);
    }

    private function syncProgress(UserProgress $progress, Course $course): void
    {
        $lessons = $course->lessons()->orderBy('id')->get();
        $totalPages = $this->coursePageCount($lessons);
        $hasQuiz = $course->quizzes()->where('is_active', true)->exists();

        if ($totalPages === 0) {
            $progress->progress = 0;
            $progress->completed = false;
            $progress->save();

            return;
        }

        $pagesViewed = min(max(0, (int) $progress->pages_viewed), $totalPages);
        $pagesProgress = (int) round(($pagesViewed / $totalPages) * ($hasQuiz ? 70 : 100));

        if ($hasQuiz && $progress->quiz_passed && $pagesViewed >= $totalPages) {
            $computed = 100;
        } else {
            $computed = $pagesProgress;
        }

        $progress->progress = $computed;
        $progress->completed = $hasQuiz ? ($progress->quiz_passed && $pagesViewed >= $totalPages) : ($pagesViewed >= $totalPages);
        $progress->save();
    }

    private function coursePageCount($lessons): int
    {
        return max(0, $lessons->sum(function (Lesson $lesson) {
            return $this->lessonPageCount($lesson);
        }));
    }

    private function lessonPageCount(Lesson $lesson): int
    {
        if (($lesson->file_mime === 'application/pdf' || str_ends_with(strtolower((string) $lesson->file_path), '.pdf')) && $lesson->file_path) {
            $path = Storage::disk('public')->path($lesson->file_path);

            if (is_file($path)) {
                $contents = @file_get_contents($path);

                if ($contents !== false) {
                    $pageCountFromPages = $this->extractPdfPageCount($contents);

                    if ($pageCountFromPages > 0) {
                        return $pageCountFromPages;
                    }
                }
            }
        }

        if (! empty($lesson->page_count)) {
            return max(1, (int) $lesson->page_count);
        }

        return 1;
    }

    private function extractPdfPageCount(string $contents): int
    {
        $counts = [];

        if (preg_match_all('/\/Count\s+(\d+)/', $contents, $matches) && ! empty($matches[1])) {
            $counts = array_merge($counts, array_map('intval', $matches[1]));
        }

        if (preg_match_all('/\/Type\s*\/Page\b/', $contents, $matches) && ! empty($matches[0])) {
            $counts[] = count($matches[0]);
        }

        $counts = array_filter($counts, fn ($value) => $value > 0);

        return $counts ? max($counts) : 0;
    }

    private function lessonForPage($lessons, int $page): ?Lesson
    {
        $cursor = 0;

        foreach ($lessons as $lesson) {
            $cursor += $this->lessonPageCount($lesson);

            if ($page <= $cursor) {
                return $lesson;
            }
        }

        return $lessons->last();
    }

    private function lessonStartPage($lessons, Lesson $target): int
    {
        $cursor = 1;

        foreach ($lessons as $lesson) {
            if ($lesson->id === $target->id) {
                return $cursor;
            }

            $cursor += $this->lessonPageCount($lesson);
        }

        return 1;
    }
}
