<?php


namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;


class CourseController extends Controller
{
public function __construct()
{
$this->middleware(['auth','is_admin']);
}


public function index()
{
$courses = Course::paginate(15);
return view('admin.courses.index', compact('courses'));
}


public function create()
{
return view('admin.courses.create');
}


public function store(Request $request)
{
$data = $request->validate([
'title' => 'required|string|max:255',
'description' => 'nullable|string',
'price' => 'required|numeric|min:0',
]);


Course::create($data);


return redirect()->route('admin.courses.index')->with('success','Course created.');
}


public function edit(Course $course)
{
return view('admin.courses.edit', compact('course'));
}


public function update(Request $request, Course $course)
{
$data = $request->validate([
'title' => 'required|string|max:255',
'description' => 'nullable|string',
'price' => 'required|numeric|min:0',
]);


$course->update($data);


    return redirect()->route('admin.courses.index')->with('success','Course updated.');
}


    public function destroy(Course $course)
{
$course->delete();
return redirect()->route('admin.courses.index')->with('success','Course deleted.');
}


}
