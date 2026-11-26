@extends('admin.layout')

@section('content')
<div class="container">
    <h3 class="mb-4">Users Form Data (Demo)</h3>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Email</th>
                        <th>Password (hashed)</th>
                        <th>File</th>
                        <th>Checked?</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>john.doe@example.com</td>
                        <td>$2y$10$abc123hashedPassword</td>
                        <td><a href="#">View File</a></td>
                        <td>✅ Yes</td>
                        <td>28-Aug-2025 12:30 PM</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>jane.smith@example.com</td>
                        <td>$2y$10$xyz456hashedPassword</td>
                        <td>N/A</td>
                        <td>❌ No</td>
                        <td>28-Aug-2025 01:10 PM</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
