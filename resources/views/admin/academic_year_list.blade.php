@extends('admin.layout')

@section('content')
<style>
    body {
        background: #f1f3f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    }
    table.dataTable thead {
        background: #007bff;
        color: #fff;
    }
    table.dataTable tbody tr:hover {
        background: #f1f7ff;
    }
    .badge {
        background-color: #007bff;
        color: white;
        padding: 5px 8px;
        border-radius: 5px;
        font-size: 12px;
        margin: 2px;
        display: inline-block;
    }
</style>

<div class="container mt-4">
    <h3 class="mb-4">Academic Year List</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            <table id="academicYearTable" class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Academic Year</th>
                        {{-- <th>Months</th> --}}
                        <th>Created Time</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($academic_year as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name }}</td>
                            {{-- <td>
                                @php
                                    $months = json_decode($item->months, true);
                                @endphp
                                @if(is_array($months))
                                    @foreach ($months as $month)
                                        <span class="badge">{{ $month }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">No months</span>
                                @endif
                            </td> --}}
                            <td>{{ $item->created_at->format('d M, Y h:i A') }}</td>
                            <td>
                                <a href="{{ route('academic-year.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                            <td>
                                <a href="{{ route('academic-year.delete', $item->id) }}" onclick="return confirm('Are you sure want to delete?');" class="btn btn-danger btn-sm">Delete</a>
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
<!-- jQuery & DataTables -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- ✅ Add Buttons Extension CSS + JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

<script>
$(document).ready(function() {
    $('#academicYearTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis']
    });
});
</script>
@endsection

