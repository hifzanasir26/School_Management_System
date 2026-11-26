@extends('admin.layout')

@section('content')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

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

        table.dataTable thead {
            background: #007bff;
            color: #fff;
        }

        table.dataTable tbody tr:hover {
            background: #f1f7ff;
            transition: 0.2s;
        }

        .btn-sm {
            font-size: 13px;
            padding: 4px 10px;
        }
    </style>

    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="form-header">
                <span>Manage Timetable</span>
            </div>

            <div class="card-body">
                {{-- Success Message --}}
                @if (Session::has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ Session::get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Filter Form --}}
                <div class="card-header bg-light mb-3">
                    <form method="GET" class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <select name="class_id" id="class_id" class="form-control">
                                <option value="" selected disabled>Filter by Class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}"
                                        {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>

                        {{-- <div class="col-md-2">
                            <a href="{{ route('timetable.read') }}" class="btn btn-secondary w-100">Reset</a>
                        </div> --}}
                    </form>
                </div>

                {{-- Timetable Table --}}
                <div class="table-responsive">
                    <table id="timetableTable" class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Class</th>
                                <th>Batch</th> <!-- ✅ Added -->
                                <th>Day</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Room No</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($timetables as $timetable)
                                <tr>
                                    <td>{{ $timetable->id }}</td>
                                    <td>{{ $timetable->class->name ?? '—' }}</td>
                                    <td>{{ $timetable->batch ?? '—' }}</td> <!-- ✅ Added -->
                                    <td>{{ $timetable->day->name ?? '—' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($timetable->start_time)->format('h:i A') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($timetable->end_time)->format('h:i A') }}</td>
                                    <td>{{ $timetable->room_no ?? '—' }}</td>
                                    <td class="d-flex">
                                        <a href="{{ route('timetable.edit', $timetable->id) }}"
                                            class="btn btn-warning btn-sm">✏️ Edit</a>
                                        <a href="{{ route('timetable.delete', $timetable->id) }}"
                                            onclick="return confirm('Delete this record?')" class="btn btn-danger btn-sm">🗑
                                            Delete</a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection
