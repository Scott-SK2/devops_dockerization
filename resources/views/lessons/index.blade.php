@extends('layouts.app')

@section('content')
    <h1>Lessons Schedule</h1>

    <!-- Form for Creating a New Lesson -->
    <form action="{{ route('lessons.store') }}" method="POST">
        @csrf
        <select name="course_id">
            @foreach ($courses as $course)
                <option value="{{ $course->id }}">{{ $course->course_name }}</option>
            @endforeach
        </select>
        <input type="date" name="lesson_date" placeholder="Lesson Date" required>
        <input type="time" name="lesson_time" placeholder="Lesson Time" required>
        <button type="submit">Add Lesson</button>
    </form>

    <!-- Lessons Listing Table -->
    <table>
        <thead>
            <tr>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Add Attendance</th>
                <th>Show Attendances</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lessons as $lesson)
                <tr>
                    <td>{{ $lesson->course->course_code }}</td>
                    <td>{{ $lesson->course->course_name }}</td>
                    <td>{{ $lesson->lesson_date }}</td>
                    <td>{{ $lesson->lesson_time }}</td>
                    <td><a href="{{ route('attendances.create', $lesson) }}">Add Attendance</a></td>
                    <td><a href="{{ route('lessons.attendances', $lesson) }}">Show Attendances</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
