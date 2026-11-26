@extends('admin.layout')

@section('content')
<div class="container">
    <h2 class="mb-4 text-primary">📋 Teacher Attendance - {{ $date }}</h2>

    @if(session('success')) 
        <div class="alert alert-success">{{ session('success') }}</div> 
    @endif

    <form action="{{ route('admin.teacher.attendance.store') }}" method="POST" class="card shadow-sm p-4">
        @csrf
        <div class="form-group mb-3">
            <label class="font-weight-bold">Select Date</label>
            <input type="date" name="date" value="{{ $date }}" class="form-control" />
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th>Teacher</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Leave</th>
                        <th>Reason</th> {{-- 👈 New column --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                        @php
                            $existingStatus = $existing[$teacher->id]->status ?? null;
                            $existingReason = $existing[$teacher->id]->reason ?? null;
                        @endphp
                        <tr>
                            <td class="text-left font-weight-bold">{{ $teacher->name }}</td>
                            <td>
                                <input type="radio" name="status[{{ $teacher->id }}]" value="present"
                                    {{ old("status.{$teacher->id}", $existingStatus) === 'present' ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="radio" name="status[{{ $teacher->id }}]" value="absent"
                                    {{ old("status.{$teacher->id}", $existingStatus) === 'absent' ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="radio" name="status[{{ $teacher->id }}]" value="leave"
                                    {{ old("status.{$teacher->id}", $existingStatus) === 'leave' ? 'checked' : '' }}>
                            </td>
                            <td>
    <input type="text" name="reason[{{ $teacher->id }}]"
           value="{{ old("reason.{$teacher->id}", $existing[$teacher->id]->reason ?? '') }}"
           class="form-control" placeholder="Enter reason (if any)">
</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button class="btn btn-primary mt-3">
            💾 Save Attendance
        </button>
    </form>
</div>
@endsection
