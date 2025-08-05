<!-- @extends('layouts.app')

@section('content')
    <h1>Create New Lesson</h1>
    <form action="{{ route('lessons.store') }}" method="POST">
        @csrf
        <label for="course">Course:</label>
        <select name="course_id" id="course">
            @foreach ($courses as $course)
                <option value="{{ $course->id }}">{{ $course->course_name }}</option>
            @endforeach
        </select>
        <label for="lesson_date">Lesson Date:</label>
        <input type="date" name="lesson_date" id="lesson_date">
        <label for="lesson_time">Lesson Time:</label>
        <input type="time" name="lesson_time" id="lesson_time">
        <button type="submit">Create Lesson</button>
    </form>
@endsection -->
