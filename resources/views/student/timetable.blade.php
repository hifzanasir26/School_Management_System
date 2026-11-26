@extends('student.layout')

@section('content')
@php $me = \Illuminate\Support\Facades\Auth::user(); @endphp
<div class="container mt-4">
    <h3 class="mb-4">Welcome, {{ $me->name ?? 'Student' }}</h3>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <strong>Your Class & Batch Details</strong>
        </div>
        <div class="card-body">
            <p><strong>Class:</strong> {{ $me->studentClass->name ?? 'N/A' }}</p>
            <p><strong>Batch:</strong> {{ optional($me->batch)->name ?? ($me->batch ?? 'N/A') }}</p>
            <p><strong>Academic Year:</strong> {{ $me->studentAcademicYear->name ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">Your Class Timetable</div>
        <div class="card-body">
            @if(!empty($timetable) && count($timetable))
                @foreach ($timetable as $day => $details)
                    <h5 class="text-primary mt-3">{{ $day }}</h5>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Batch</th>
                                <th>Class Name</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Room No</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($details as $slot)
                                <tr>
                                    <td>{{ $slot['batch'] }}</td>
                                    <td>{{ $slot['class_name'] }}</td>
                                    <td>{{ $slot['start_time'] }}</td>
                                    <td>{{ $slot['end_time'] }}</td>
                                    <td>{{ $slot['room_no'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            @else
                <p>No timetable found for your class/batch.</p>
            @endif
        </div>
    </div>
</div>
@endsection
