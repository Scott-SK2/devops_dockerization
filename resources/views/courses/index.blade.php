@extends('layouts.app')

@section('content')
    <h1>Courses</h1>
    
    <!-- Form for Creating a New Course -->
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <input type="text" name="course_code" placeholder="Course Code" required>
        <input type="text" name="course_name" placeholder="Course Name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <button type="submit">Add Course</button>
    </form>

    <!-- Course Listing Table -->
    <table>
        <thead>
            <tr>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->course_code }}</td>
                    <td>{{ $course->course_name }}</td>
                    <td>{{ $course->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No courses available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
