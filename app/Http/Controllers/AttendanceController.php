<?php

// app/Http/Controllers/AttendanceController.php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Lesson $lesson)
    {
        $attendances = $lesson->attendances()->with('student')->get();
        $students = Student::all();

        return view('attendances.index', compact('attendances', 'students','lesson'));
    }

    public function create(Lesson $lesson)
    {
        // Assuming each lesson has a list of students
        // $students = $lesson->students;
        $students = Student::all();

    
        return view('attendances.create', compact('lesson', 'students'));
    }

    public function store(Request $request, Lesson $lesson)
    {
        // Logic to handle the attendance submission
        foreach ($request->attendance as $studentId => $isPresent) {
            Attendance::updateOrCreate(
                ['lesson_id' => $lesson->id, 'student_id' => $studentId],
                ['is_present' => $isPresent]
            );
        }

        return redirect()->route('lessons.attendances', $lesson);
    }
}
