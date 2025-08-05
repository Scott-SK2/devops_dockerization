<!-- @extends('layouts.app')

@section('content')
    <h1>Create New Course</h1>
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <label for="course_name">Course Name:</label>
        <input type="text" name="course_name" id="course_name">
        <label for="description">Description:</label>
        <textarea name="description" id="description"></textarea>
        <button type="submit">Create Course</button>
    </form>
@endsection -->
