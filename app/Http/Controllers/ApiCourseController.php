<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class ApiCourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = Course::withCount('students')->get()->map(function($course) use ($user) {
            return [
                'title' => $course->title,
                'price' => $course->price,
                'students_count' => $course->students_count,
                'is_enrolled' => $user ? $user->courses->contains($course->id) : false,
            ];
        });

        return response()->json($courses);
    }
}
