@extends('admin.layout')

@section('content')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            max-width: 100%;
            margin: 40px auto;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        }

        .card-body {
            overflow-x: auto;
        }

        table.dataTable thead {
            background: #007bff;
            color: #fff;
            white-space: nowrap;
        }

        table.dataTable tbody tr:hover {
            background: #f1f7ff;
        }

        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 4px;
            padding: 6px 12px;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-danger,
        .btn-light {
            border-radius: 4px;
            padding: 6px 12px;
        }
    </style>

    <div class="container mt-4">
        <h3 class="mb-4">Fee Structure List</h3>

        {{-- Filter Form --}}
        <form action="">
            <div class="form-group col-md-4">
                <label for="">Select Academic Year</label>
                <select name="academic_year_id" class="form-control">
                    <option value="" disabled selected>Select Academic Year</option>
                    @foreach ($academic_years as $academic_year)
                        <option value="{{ $academic_year->id }}"
                            {{ $academic_year->id == request('academic_year_id') ? 'selected' : '' }}>
                            {{ $academic_year->name }}
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group col-md-4">
                <label for="">Select Class</label>
                <select name="class_id" class="form-control">
                    <option value="" disabled selected>Select Class</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ $class->id == request('class_id') ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
                @error('class_id')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group col-md-4">
    <label for="">Select Student</label>
    <select name="student_id" class="form-control">
        <option value="" disabled selected>Select Student</option>
        @foreach ($students as $student)
            <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                {{ $student->name }}
            </option>
        @endforeach
    </select>
</div>

            <div class="col-md-4 form-group">
                <button type="submit" class="btn btn-success">Filter Data</button>
            </div>
        </form>

        <!-- Table -->
        <!-- Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                @if (Session::has('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                @endif
                <table id="feeTable" class="table table-bordered table-striped nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Academic Year</th>
                            {{-- <th>Month</th> <!-- ✅ New Column --> --}}
                            <th>Class</th>
                            {{-- <th>Fee Head</th> --}}
                            <th>Student</th>
                            <th>Phone</th>
                            <th>Decided Fee</th>
                            <th>Total Fee</th>
                            <th>Created Time</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($feeStructure as $fee)
                            <tr>
                                <td>{{ $fee->id }}</td>
                                <td>{{ $fee->academicYear->name ?? '-' }}</td>
                                {{-- <td>{{ $fee->month ?? '-' }}</td> <!-- ✅ Show Month --> --}}
                                <td>{{ $fee->class->name ?? '-' }}</td>
                                {{-- <td>{{ $fee->feeHead->name ?? '-' }}</td> --}}
                                <td>{{ $fee->student->name ?? '-' }}</td>
                                <td>{{ $fee->student->mobno ?? '-' }}</td>
                                <td>{{ number_format($fee->student->decided_fee ?? 0, 2) }}</td>
                                <td><strong>{{ number_format($fee->total_amount, 2) }}</strong></td>
                                <td>{{ $fee->created_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('fee-structure.edit', $fee->id) }}"
                                        class="btn btn-primary btn-sm">Edit</a>
                                </td>
                                {{-- <td>
                                    <a href="{{ route('fee-structure.delete', $fee->id) }}"
                                        onclick="return confirm('Are you sure want to delete?');"
                                        class="btn btn-danger btn-sm">Delete</a>
                                </td> --}}
                                      <td>
                                        <a href="javascript:void(0);"
                                            onclick="event.preventDefault(); document.getElementById('delete-form-{{ $fee->id }}').submit();"
                                            class="btn btn-danger btn-sm">
                                            🗑 Delete
                                        </a>

                                        <form action="{{ route('feestructure.trash', $fee->id) }}"
                                            id="delete-form-{{ $fee->id }}" method="POST" style="display:none;">
                                            @csrf
                                        </form>
                                    </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    </div>
@endsection

@section('customJs')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables CSS & JS -->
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
            $('#feeTable').DataTable({
                scrollX: true,
                responsive: true,
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis']
            });
        });
    </script>
@endsection
