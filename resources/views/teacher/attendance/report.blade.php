@extends('teacher.layout')
@section('content')
    <style>
        .custom-select {
            border-radius: 6px;
            padding: 8px 12px;
            height: 42px;
            font-size: 14px;
        }
        .dt-buttons {
            float: right;
            margin-left: 10px;
        }
        .dt-button {
            border-radius: 6px !important;
            margin: 2px !important;
        }
    </style>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <div class="container py-4">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">📊 Attendance Report</h4>
                <small class="fw-light">Daily & Monthly student attendance</small>
            </div>

            <div class="card-body">
                {{-- Filter Form --}}
               <form method="GET" class="row g-3 mb-4">
    <!-- Class Select -->
    <div class="col-md-3">
        <label class="form-label fw-semibold">Select Class</label>
        <select name="class_id" class="form-select custom-select" onchange="this.form.submit()">
            <option value="">-- Select --</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>
                    {{ $class->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Student Select (show only if class selected) -->
 @if($selectedClass)
    <div class="col-md-3">
        <label class="form-label fw-semibold">Select Student</label>
        <select name="student_id" class="form-select custom-select">
            <option value="">-- All Students --</option>
            @foreach ($classes->where('id', $selectedClass)->first()->students as $student)
                <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                    {{ $student->name }}
                </option>
            @endforeach
        </select>
    </div>
@endif


    <!-- Date -->
    <div class="col-md-2">
        <label class="form-label fw-semibold">Select Date</label>
        <input type="date" name="date" value="{{ $date }}" class="form-control">
    </div>

    <!-- Month -->
    <div class="col-md-2">
        <label class="form-label fw-semibold">Select Month</label>
        <select name="month" class="form-select custom-select">
            <option value="">-- All --</option>
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                </option>
            @endfor
        </select>
    </div>

    <!-- Year -->
    <div class="col-md-2">
        <label class="form-label fw-semibold">Select Year</label>
        <select name="year" class="form-select custom-select">
            <option value="">-- All --</option>
            @for ($y = date('Y'); $y >= 2020; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endfor
        </select>
    </div>

    <!-- Filter Button -->
    <div class="col-md-2 d-flex align-items-end mt-3">
        <button class="btn btn-primary w-100">
            <i class="bi bi-funnel"></i> Filter
        </button>
    </div>
</form>


                {{-- Attendance Table --}}
                <div class="table-responsive">
                    <table id="attendanceTable" class="table table-hover table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>Date</th>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Status</th>
                                <th>Reason</th>
                                <th>Marked At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendance as $a)
                                <tr class="text-center">
                                    <td>{{ $a->date }}</td>
                                    <td class="fw-semibold">{{ $a->student->name }}</td>
                                    <td>{{ $a->class->name }}</td>
                                    <td>
                                        @if ($a->status == 'present')
                                            <span class="badge bg-success px-3 py-2">Present</span>
                                        @elseif($a->status == 'absent')
                                            <span class="badge bg-danger px-3 py-2">Absent</span>
                                        @else
                                            <span class="badge bg-warning text-dark px-3 py-2">Leave</span>
                                        @endif
                                    </td>
                                    <td>{{ $a->reason ?? '-' }}</td>
                                    <td>
                                        <span class="text-muted">
                                            {{ $a->marked_at ? \Carbon\Carbon::parse($a->marked_at)->format('h:i A') : '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-exclamation-circle"></i> No records found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- Export Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#attendanceTable').DataTable({
                dom: '<"row mb-2"<"col-md-6"l><"col-md-6 text-end"B>>tipr',
                buttons: [
                    { extend: 'copy', className: 'btn btn-sm btn-secondary' },
                    { extend: 'csv', className: 'btn btn-sm btn-info' },
                    { extend: 'excel', className: 'btn btn-sm btn-success' },
                    { extend: 'pdf', className: 'btn btn-sm btn-danger',
                        title: 'Attendance Report',
                        messageTop: 'Class: {{ $selectedClass ? $classes->where("id", $selectedClass)->first()->name : "All" }} | Date: {{ $date ?? "All" }} | Month: {{ request("month") ?? "All" }} | Year: {{ request("year") ?? "All" }}'
                    },
                    { extend: 'print', className: 'btn btn-sm btn-primary',
                        title: 'Attendance Report',
                        messageTop: 'Class: {{ $selectedClass ? $classes->where("id", $selectedClass)->first()->name : "All" }} | Date: {{ $date ?? "All" }} | Month: {{ request("month") ?? "All" }} | Year: {{ request("year") ?? "All" }}'
                    }
                ],
                pageLength: 10,
                responsive: true
            });
        });
    </script>
@endsection
