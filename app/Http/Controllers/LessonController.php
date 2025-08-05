<?php


namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with('course')->orderBy('lesson_date')->orderBy('lesson_time')->get();
        $courses = Course::all(); // Fetch all courses

        // return view('lessons.index', compact('lessons'));
        return view('lessons.index', compact('lessons', 'courses'));

    }


    public function create()
    {
        $courses = Course::all(); // Fetch all courses for the dropdown
        return view('lessons.create', compact('courses'));
    }

     public function store(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'lesson_date' => 'required|date',
            'lesson_time' => 'required',
        ]);

        // Create a new lesson with the validated data
        $lesson = Lesson::create($validatedData);

        // Redirect to a specific route (e.g., lessons.index) with a success message
        return redirect()->route('lessons.index')->with('success', 'Lesson created successfully.');
    }
}