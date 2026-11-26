@extends('teacher.layout')

@section('content')
<style>
    body {
        background: #f1f3f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-container,
    .card {
        max-width: 1100px;
        margin: 40px auto;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(90deg, #007bff, #0056b3);
        color: #fff;
        padding: 16px 24px;
        font-size: 20px;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .filter-form {
        margin-bottom: 20px;
        background: #f9fbfd;
        padding: 15px 20px;
        border-radius: 8px;
        border: 1px solid #e3e6ea;
    }

    table thead {
        background: #007bff;
        color: #fff;
    }
</style>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="form-header">
            <span>📋 Mark Student Attendance</span>
        </div>
        <div class="card-body">

            @if (Session::has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ Session::get('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Filter Form -->
            <form action="" method="GET" class="filter-form">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <select name="class_id" class="form-control" required>
                            <option value="">Select Class</option>
                            @foreach ($classes as $item)
                                <option value="{{ $item->id }}"
                                    {{ $item->id == request('class_id') ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="date" class="form-control" value="{{ $date }}" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-sm">
                            🔍 Load Students
                        </button>
                    </div>
                </div>
            </form>

            @if ($students->count())
                <!-- Attendance Table -->
                <form action="{{ route('attendance.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $selectedClass }}">
                    <input type="hidden" name="date" value="{{ $date }}">

                    <div class="table-responsive mt-3">
                        <table id="attendanceTable" class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                    <th>Leave</th>
                                    <th>Reason</th>
                                   
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $student)
                                    <tr>
                                        <td>{{ $student->name }}</td>
                                        <td class="text-center">
                                            <input type="radio" name="attendance[{{ $student->id }}][status]" value="present" checked>
                                        </td>
                                        <td class="text-center">
                                            <input type="radio" name="attendance[{{ $student->id }}][status]" value="absent">
                                        </td>
                                        <td class="text-center">
                                            <input type="radio" name="attendance[{{ $student->id }}][status]" value="leave">
                                        </td>
                                        <td>
                                            <input type="text" name="attendance[{{ $student->id }}][reason]" class="form-control form-control-sm" placeholder="Reason (if any)">
                                        </td>
                                       
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- ✅ Submit button -->
                    <button type="submit" class="btn btn-success mt-3 w-100">
                        💾 Save & View Attendance
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection

@section('customJs')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#attendanceTable').DataTable({
            paging: false,
            searching: false,
            info: false
        });
    });
</script>
@endsection
