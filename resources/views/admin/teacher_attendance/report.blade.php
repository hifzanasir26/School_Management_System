{{-- @extends('admin.layout')

@section('content')
<div class="container">
    <h2 class="mb-4 text-primary">📊 Teacher Attendance Report - {{ $teacher->name }}</h2>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.teacher.attendance.report', $teacher->id) }}" class="card shadow-sm p-3 mb-4">
        <div class="form-row">
            <div class="col-md-3 mb-2">
                <label class="font-weight-bold">Month</label>
                <select name="month" class="form-control">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <label class="font-weight-bold">Year</label>
                <input type="number" name="year" value="{{ $year }}" class="form-control" />
            </div>
            <div class="col-md-3 mb-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">🔍 Filter</button>
            </div>
        </div>
    </form>

    <!-- Summary Section -->
    <div class="alert alert-info">
        <strong>Summary:</strong><br>
        ✅ <strong>Present:</strong> {{ $present }} days <br>
        ❌ <strong>Absent:</strong> {{ $absent }} days <br>
        📝 <strong>Leave:</strong> {{ $leave }} days
    </div>

    <!-- Report Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="thead-dark">
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendance as $record)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($record->date)->format('d M Y') }}</td>
                        <td>
                            @if($record->status === 'present')
                                <span class="badge badge-success">Present</span>
                            @elseif($record->status === 'absent')
                                <span class="badge badge-danger">Absent</span>
                            @else
                                <span class="badge badge-warning text-dark">Leave</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center text-muted">No attendance found for this month.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection --}}
