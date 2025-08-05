@extends('layouts.app')

@section('content')
    <h1>Attendance Records</h1>

    @php
        $presentCount = 0;
    @endphp

    @foreach ($attendances as $attendance)
        <p>
            {{ $attendance->student->matricule }} - 
            {{ $attendance->student->first_name }} {{ $attendance->student->last_name }}: 
            @if ($attendance->is_present)
                {{ 'Present' }}
                @php $presentCount++; @endphp
            @else
                {{ 'Absent' }}
            @endif
        </p>
    @endforeach

    <p><strong>Number of Present Students: {{ $presentCount }}</strong></p>
@endsection
