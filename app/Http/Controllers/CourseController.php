<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'course_code' => 'required|unique:courses,course_code',
            'course_name' => 'required',
            'description' => 'nullable',
        ]);

        // Create a new course with the validated data
        Course::create($validatedData);

        // Redirect to a specific route (e.g., courses.index) with a success message
        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

}
