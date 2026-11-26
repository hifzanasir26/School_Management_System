@extends('admin.layout')

@section('content')
<style>
    body {
        background: #f1f3f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .form-container, .card {
        max-width: 1100px;
        margin: 40px auto;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .form-header {
        background: linear-gradient(90deg, #007bff, #0056b3);
        color: #fff;
        padding: 16px 24px;
        font-size: 20px;
        font-weight: 600;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .form-body {
        padding: 24px;
    }
    .btn-primary {
        background: #007bff;
        border: none;
        border-radius: 6px;
        padding: 8px 20px;
        font-size: 14px;
        font-weight: 500;
    }
    .btn-primary:hover {
        background: #0056b3;
    }
    .btn-danger, .btn-light {
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 13px;
    }
    table.dataTable thead {
        background: #007bff;
        color: #fff;
    }
    table.dataTable tbody tr:hover {
        background: #f1f7ff;
        transition: 0.2s;
    }
    .filter-form {
        margin-bottom: 20px;
        background: #f9fbfd;
        padding: 15px 20px;
        border-radius: 8px;
        border: 1px solid #e3e6ea;
    }
    .filter-form select, .filter-form input {
        border-radius: 6px;
        font-size: 14px;
    }
</style>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="form-header">
            <span>📋 Teacher List</span>
        </div>
        <div class="card-body">

            @if (Session::has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{Session::get('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

        

            <!-- Table -->
            <div class="table-responsive mt-3">
                <table id="academicYearTable" class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Father's Name</th>
                            {{-- <th>Mother's Name</th> --}}
                            <th>CNIC</th>
                            <th>Date Of Birth</th>
                            <th>Mobile Number</th>
                            <th>Email</th>
                            <th>Created Time</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teachers as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->father_name }}</td>
                                {{-- <td>{{ $item->mother_name }}</td> --}}
                                <td>{{ $item->cnic }}</td>
                                <td>{{ $item->dob }}</td>
                                <td>{{ $item->mobno }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->created_at->format('d M, Y h:i A') }}</td>
                                <td><a href="{{route('teacher.edit', $item->id)}}" class="btn btn-primary btn-sm">✏️ Edit</a></td>
                                {{-- <td><a href="{{route('teacher.delete', $item->id)}}" onclick="return confirm('Are you sure want to delete?');" class="btn btn-danger btn-sm">🗑 Delete</a></td> --}}
                                      <td>
                                        <a href="javascript:void(0);"
                                            onclick="event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit();"
                                            class="btn btn-danger btn-sm">
                                            🗑 Delete
                                        </a>

                                        <form action="{{ route('student.trash', $item->id) }}"
                                            id="delete-form-{{ $item->id }}" method="POST" style="display:none;">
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
    $('#academicYearTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copy', className: 'btn btn-light btn-sm' },
            { extend: 'csv', className: 'btn btn-light btn-sm' },
            { extend: 'excel', className: 'btn btn-light btn-sm' },
            { extend: 'pdf', className: 'btn btn-light btn-sm' },
            { extend: 'print', className: 'btn btn-light btn-sm' },
            { extend: 'colvis', className: 'btn btn-light btn-sm' }
        ]
    });
});
</script>
@endsection
