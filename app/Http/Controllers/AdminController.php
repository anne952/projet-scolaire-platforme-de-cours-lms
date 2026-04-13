<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user?->isAdmin()) {
            return redirect()->route('student.dashboard');
        }

        $courses = Course::query()->latest()->get();
        $lessons = Lesson::query()->with('course:id,title')->latest()->get();
        $quizzes = Quiz::query()->with('course:id,title')->latest()->get();
        $users = User::query()->latest()->get();

        $pendingItems = [
            $users->where('role', '!=', 'admin')->count() . ' comptes apprenants a verifier',
            $courses->where('status', 'brouillon')->count() . ' cours en brouillon a publier',
            $quizzes->where('is_active', false)->count() . ' quiz inactifs a revoir',
        ];

        $recentActivity = [
            ['label' => 'Cours', 'detail' => $courses->first()?->title ? ('Dernier cours: ' . $courses->first()->title) : 'Aucun cours cree'],
            ['label' => 'Contenus', 'detail' => $lessons->first()?->title ? ('Derniere lecon: ' . $lessons->first()->title) : 'Aucun contenu ajoute'],
            ['label' => 'Quiz', 'detail' => $quizzes->first()?->title ? ('Dernier quiz: ' . $quizzes->first()->title) : 'Aucun quiz cree'],
        ];

        return view('admin.dashboard', [
            'adminName' => $user->name,
            'today' => now()->locale('fr')->translatedFormat('d F Y'),
            'metrics' => [
                ['label' => 'Utilisateurs', 'value' => $users->count(), 'delta' => $users->where('role', 'admin')->count() . ' admin(s)', 'icon' => 'fa-users'],
                ['label' => 'Cours', 'value' => $courses->count(), 'delta' => $courses->where('status', 'publie')->count() . ' publie(s)', 'icon' => 'fa-book-open'],
                ['label' => 'Contenus', 'value' => $lessons->count(), 'delta' => $lessons->where('type', 'video')->count() . ' videos', 'icon' => 'fa-file-lines'],
                ['label' => 'Quiz', 'value' => $quizzes->count(), 'delta' => $quizzes->where('is_active', true)->count() . ' actif(s)', 'icon' => 'fa-clipboard-check'],
            ],
            'pendingItems' => $pendingItems,
            'recentActivity' => $recentActivity,
            'courses' => $courses,
            'lessons' => $lessons,
            'quizzes' => $quizzes,
            'users' => $users,
        ]);
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        if ($guard = $this->redirectIfNotAdmin($request)) {
            return $guard;
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1500'],
            'status' => ['required', 'in:brouillon,publie'],
        ]);

        Course::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Cours cree avec succes.');
    }

    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        if ($guard = $this->redirectIfNotAdmin($request)) {
            return $guard;
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1500'],
            'status' => ['required', 'in:brouillon,publie'],
        ]);

        $course->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Cours modifie avec succes.');
    }

    public function storeLesson(Request $request): RedirectResponse
    {
        if ($guard = $this->redirectIfNotAdmin($request)) {
            return $guard;
        }

        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:pdf,word,video'],
            'description' => ['nullable', 'string', 'max:1500'],
            'content_file' => ['required', 'file', 'mimes:pdf,doc,docx,mp4,mov,avi,webm', 'max:51200'],
        ]);

        $uploadedFile = $request->file('content_file');
        $data['file_path'] = $uploadedFile->store('lesson-files', 'public');
        $data['file_original_name'] = $uploadedFile->getClientOriginalName();
        $data['file_mime'] = $uploadedFile->getClientMimeType();
        $data['file_size'] = $uploadedFile->getSize();
        $data['page_count'] = $this->countLessonPages($uploadedFile);
        unset($data['content_file']);

        Lesson::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Contenu ajoute avec succes.');
    }

    public function updateLesson(Request $request, Lesson $lesson): RedirectResponse
    {
        if ($guard = $this->redirectIfNotAdmin($request)) {
            return $guard;
        }

        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:pdf,word,video'],
            'description' => ['nullable', 'string', 'max:1500'],
            'content_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,mp4,mov,avi,webm', 'max:51200'],
        ]);

        if ($request->hasFile('content_file')) {
            if ($lesson->file_path) {
                Storage::disk('public')->delete($lesson->file_path);
            }

            $uploadedFile = $request->file('content_file');
            $data['file_path'] = $uploadedFile->store('lesson-files', 'public');
            $data['file_original_name'] = $uploadedFile->getClientOriginalName();
            $data['file_mime'] = $uploadedFile->getClientMimeType();
            $data['file_size'] = $uploadedFile->getSize();
            $data['page_count'] = $this->countLessonPages($uploadedFile);
        }

        unset($data['content_file']);

        $lesson->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Contenu modifie avec succes.');
    }

    public function storeQuiz(Request $request): RedirectResponse
    {
        if ($guard = $this->redirectIfNotAdmin($request)) {
            return $guard;
        }

        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:1500'],
            'is_active' => ['required', 'boolean'],
        ]);

        Quiz::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Quiz cree avec succes.');
    }

    public function updateQuiz(Request $request, Quiz $quiz): RedirectResponse
    {
        if ($guard = $this->redirectIfNotAdmin($request)) {
            return $guard;
        }

        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:1500'],
            'is_active' => ['required', 'boolean'],
        ]);

        $quiz->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Quiz modifie avec succes.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        if ($guard = $this->redirectIfNotAdmin($request)) {
            return $guard;
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,apprenant'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Utilisateur ajoute avec succes.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        if ($guard = $this->redirectIfNotAdmin($request)) {
            return $guard;
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:admin,apprenant'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ];

        if (! empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.dashboard')->with('success', 'Utilisateur modifie avec succes.');
    }

    private function redirectIfNotAdmin(Request $request): ?RedirectResponse
    {
        if (! $request->user()?->isAdmin()) {
            return redirect()->route('student.dashboard');
        }

        return null;
    }

    private function countLessonPages(UploadedFile $file): int
    {
        $mimeType = $file->getClientMimeType();

        if ($mimeType !== 'application/pdf' && strcasecmp($file->getClientOriginalExtension(), 'pdf') !== 0) {
            return 1;
        }

        $contents = @file_get_contents($file->getPathname());

        if ($contents === false) {
            return 1;
        }

        preg_match_all('/\/Type\s*\/Page\b/', $contents, $matches);

        return max(1, count($matches[0]));
    }
}