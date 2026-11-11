<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;

class LearningController extends Controller
{
    public function show(Course $course, ?Lesson $lesson = null)
    {
        $user = auth()->user();

        if (!$user->isEnrolled($course)) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'Anda belum terdaftar di kursus ini.');
        }

        $course->loadMissing('category');
        $lessons = $course->lessons()->with('quizzes')->get();
        $completedLessonIds = LessonProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('lesson_id', $lessons->modelKeys())
            ->pluck('lesson_id')
            ->map(fn ($lessonId) => (int) $lessonId)
            ->all();
        $currentLesson = ($lesson && $lesson->exists) ? $lesson : $lessons->first();

        if (!$currentLesson) {
            return back()->with('error', 'Kursus ini belum memiliki materi.');
        }

        $currentLesson->loadMissing('quizzes');

        return view('pages.course.learn', compact('course', 'lessons', 'currentLesson', 'completedLessonIds'));
    }
}
