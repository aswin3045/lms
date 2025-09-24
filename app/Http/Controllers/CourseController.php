<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $query = Course::withCount('students')->orderBy('created_at', 'desc');
        if ($q) {
            $query->search($q);
        }
        $courses = $query->paginate(12)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->loadCount('students');
        $enrolled = auth()->check()
            ? auth()->user()->courses()->where('course_id', $course->id)->exists()
            : false;

        return view('courses.show', compact('course', 'enrolled'));
    }
}
