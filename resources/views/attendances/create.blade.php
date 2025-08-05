{{-- resources/views/attendances/create.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Attendance for Lesson</title>
</head>
<body>
    <h1>Add Attendance for Lesson: {{ $lesson->course->course_name }}</h1>

    <form action="{{ route('lessons.attendances.store', $lesson) }}" method="POST">
        @csrf
        @foreach ($students as $student)
            <div>
                <label>
                    {{ $student->first_name }} {{ $student->last_name }}
                    <input type="checkbox" name="attendance[{{ $student->id }}]" value="1">
                </label>
            </div>
        @endforeach
        <button type="submit">Submit Attendance</button>
    </form>
</body>
</html>
