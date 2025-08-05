<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::getAllStudents();
        return view('students', compact('students'));
    }

    public function store(Request $request)
    {
        $result = Student::createStudent($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return response()->json($result, 400);
        }

        // return response()->json($result, 201);
        return redirect('/students')->with('success', 'Student added successfully.');


    }

    public function show($id)
    {
        $student = Student::find($id);
        return $student ? response()->json($student, 200) : response()->json(null, 404);
    }

    public function update(Request $request, $id)
    {
        $result = Student::updateStudent($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return response()->json($result, 400);
        }

        return $result ? response()->json($result, 200) : response()->json(null, 404);
    }

    // public function destroy($id)
    // {
    //     $result = Student::deleteStudent($id);
    //     return $result ? response()->json(null, 204) : response()->json(null, 404);
    // }
    public function destroy($id)
{
    $result = Student::deleteStudent($id);

    if ($result) {
        // Redirect back to the students list with a success message if the deletion was successful.
        return redirect('/students')->with('success', 'Student deleted successfully.');
    } else {
        // Redirect back with an error message if the student was not found.
        return redirect('/students')->with('error', 'Student not found.');
    }
}
}
