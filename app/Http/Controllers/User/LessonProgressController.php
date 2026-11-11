<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonProgress;

class LessonProgressController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Lesson $lesson)
    {
        $user = auth()->user();

        abort_unless($user->isEnrolled($lesson->course), 403);

        LessonProgress::firstOrCreate(
            [
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'completed_at' => now(),
            ]
        );

        return response()->json(['completed' => true]);
    }
}
