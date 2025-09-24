<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class EnrollmentController extends Controller
{
    public function enroll($id)
    {
        $course = Course::findOrFail($id);
        $user = auth()->user();
        if (!$user) return response()->json(['message' => 'Unauthenticated'], 401);

        $user->courses()->syncWithoutDetaching([$course->id]);
        return response()->json(['message' => 'Enrolled']);
    }

    public function myCourses()
    {
        $user = auth()->user();
        if (!$user) return response()->json(['message' => 'Unauthenticated'], 401);

        return response()->json($user->courses);
    }
}
