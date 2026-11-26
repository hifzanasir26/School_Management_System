@extends('admin.layout')

@section('customCss')
<style>
    h2 {
        font-weight: 700;
        color: #4e73df;
        margin-bottom: 20px;
        margin-left: 30px;
    }

    form .row {
        background: #fff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
    }

    form label {
        font-weight: 600;
        font-size: 14px;
        color: #5a5c69;
    }

    form .btn {
        border-radius: 10px;
        font-weight: 600;
        padding: 10px 20px;
    }

    .table-wrapper {
        margin: 30px 40px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.08);
        padding: 20px;
        overflow-x: auto;
    }

    table.table {
        width: 100%;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border-collapse: collapse;
    }

    table thead {
        background: #4e73df;
        color: #fff;
    }

    table thead th {
        font-weight: 600;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: center;
    }

    table tbody tr td {
        vertical-align: middle;
        font-size: 14px;
        font-weight: 500;
        text-align: center;
    }

    table.table-sm {
        margin-top: 10px;
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        overflow: hidden;
        width: 100%;
    }

    table.table-sm thead {
        background: #f8f9fc;
        color: #4e73df;
    }

    .badge {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 8px;
        font-weight: 600;
    }

    .badge.bg-success {
        background: #1cc88a !important;
    }

    .badge.bg-danger {
        background: #e74a3b !important;
    }

    .badge.bg-warning {
        background: #f6c23e !important;
        color: #212529 !important;
    }

    td.text-center {
        font-style: italic;
        color: #858796;
        font-weight: 500;
    }

    body {
        background: #f8f9fc;
        overflow-x: hidden;
    }
</style>
@endsection


@section('content')
<h2 class="ps-4">📊 Teacher Attendance Report</h2>

<form method="GET" action="{{ route('admin.teacher.attendance.all_report') }}" class="mb-3 mt-4 mx-3">
    <div class="row g-3 mt-4 mx-3">
        <div class="col-md-3">
            <label>Month</label>
            <select name="month" class="form-control">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-md-3">
            <label>Year</label>
            <input type="number" name="year" value="{{ $year }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control">
                <option value="">All Teachers</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}" {{ $teacherId == $t->id ? 'selected' : '' }}>
                        {{ $t->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100">🔍 Filter</button>
        </div>
    </div>
</form>

<div class="table-wrapper">
    <table id="teacherAttendanceTable" class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Teacher</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Leave</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendanceData as $data)
                <tr>
                    <td><strong>{{ $data['teacher']->name }}</strong></td>
                    <td class="text-success">{{ $data['present'] }}</td>
                    <td class="text-danger">{{ $data['absent'] }}</td>
                    <td class="text-warning">{{ $data['leave'] }}</td>
                </tr>

                <tr class="teacher-detail-row">
                    <td colspan="4">
                        <table class="table table-sm table-striped teacher-detail mb-0">
                            <thead>
                                <tr class="text-center">
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['records'] as $record)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($record->date)->format('d M Y') }}</td>
                                        <td>
                                            @if ($record->status === 'present')
                                                <span class="badge bg-success">Present</span>
                                            @elseif($record->status === 'absent')
                                                <span class="badge bg-danger">Absent</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Leave</span>
                                            @endif
                                        </td>
                                        <td>{{ $record->reason ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No attendance data found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection


@section('customJs')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script>
    $(document).ready(function() {
        $('#teacherAttendanceTable').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis'],
            paging: false,
            info: false
        });
    });
</script>
@endsection
