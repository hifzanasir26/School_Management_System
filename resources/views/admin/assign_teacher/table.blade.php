@extends('admin.layout')

@section('content')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container,
        .card {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        }

        .form-header {
            background: #007bff;
            color: #fff;
            padding: 14px 20px;
            font-size: 18px;
            font-weight: 600;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-body {
            padding: 20px;
        }

        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 4px;
            padding: 8px 18px;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-danger {
            border-radius: 4px;
        }

        .btn-light {
            border-radius: 4px;
        }

        table.dataTable thead {
            background: #007bff;
            color: #fff;
        }

        table.dataTable tbody tr:hover {
            background: #f1f7ff;
        }
    </style>
    <div class="container mt-4">
        <h3 class="mb-4">Assign Subject To Teacher List</h3>

        <!-- Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                @if (Session::has('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                @endif
                <div class="card-header">
                    <form action="" class="row">
                        <div class="form-group col-md-4">
                            <select name="class_id" class="form-control" id="">
                                <option value="" disabled selected>Select Class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}"
                                        {{ $class->id == request('class_id') ? 'selected' : '' }}>{{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </form>
                </div>
                <table id="academicYearTable" class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Class Name</th>
                            {{-- <th>Subject Name</th> --}}
                            {{-- <th>Theory/Practical</th> --}}
                            <th>Teacher Name</th>
                            <th>Created Time</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assign_teachers as $assign_teacher)
                            <tr>
                                <td>{{ $assign_teacher->id }}</td>
                               <td>{{ $assign_teacher->class->name ?? 'No Class Found' }}</td>
{{-- <td>{{ $assign_teacher->subject->name ?? 'No Subject Found' }}</td> --}}
{{-- <td>{{ $assign_teacher->subject->type ?? 'N/A' }}</td> --}}
<td>{{ $assign_teacher->teacher->name ?? 'No Teacher Assigned' }}</td>

                                <td>{{ $assign_teacher->created_at }}</td>
                                <td><a href="{{ route('assign-teacher.edit', $assign_teacher->id) }}"
                                        class="btn btn-primary btn-sm">Edit</a></td>
                                <td><a href="{{ route('assign-teacher.delete', $assign_teacher->id) }}"
                                        onclick="return confirm('Are you sure want to delete?');"
                                        class="btn btn-danger btn-sm">Delete</a></td>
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
            $('#academicYearTable').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print', 'colvis'
                ]
            });
        });
    </script>
@endsection
