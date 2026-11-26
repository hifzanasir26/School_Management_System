@extends('admin.layout')

@section('customCss')
    <style>
        h2 {
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 20px;
        }

        .card {
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            border-radius: 14px 14px 0 0 !important;
            font-weight: 600;
            font-size: 16px;
        }

        form .form-label {
            font-weight: 600;
            color: #5a5c69;
        }

        table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.05);
        }

        table thead {
            background: #4e73df;
            color: #fff;
        }

        table thead th {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table tbody td {
            font-size: 14px;
            vertical-align: middle;
        }

        .badge {
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 8px;
            font-weight: 600;
        }

        .alert-success {
            border-radius: 10px;
            font-weight: 500;
        }

        .btn-sm {
            font-size: 13px;
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-outline-warning:hover {
            background: #ffc107;
            color: #212529 !important;
        }

        .btn-outline-success:hover {
            background: #198754;
            color: #fff !important;
        }

        /* Uniform Select Dropdown Styling */
        .form-select {
            height: 42px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            background-color: #fff;
            color: #495057;
            font-size: 14px;
            padding: 8px 12px;
            transition: all 0.2s ease-in-out;
            box-shadow: none;
        }

        .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.15rem rgba(78, 115, 223, 0.25);
            outline: none;
        }

        .form-label {
            font-weight: 600;
            color: #4e73df;
            margin-bottom: 5px;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-4">
        <h2>💰 Student Fees Records</h2>

        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-file-invoice-dollar me-2"></i> Manage Student Fees</span>
                <div class="d-flex gap-2">
                    <a href="{{ route('voucher.allPending') }}" class="btn btn-danger btn-sm shadow-sm" target="_blank">
                        <i class="fas fa-file-pdf me-1"></i> Download All Pending Vouchers
                    </a>
                    <a href="{{ route('student-fees.create') }}" class="btn btn-light btn-sm shadow-sm">
                        <i class="fas fa-plus-circle me-1"></i> Add New Payment
                    </a>
                </div>
            </div>

            <div class="card-body">

                {{-- Filter Form --}}
                <form method="GET" action="{{ route('student-fees.index') }}" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Select Class</label>
                        <select name="class_id" id="classSelect" class="form-select">
                            <option value="">-- All Classes --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ $request->class_id == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="col-md-4">
                        <label class="form-label">Select Student</label><br>
                        <select name="student_id" id="studentSelect" class="form-select">
                            <option value="">-- All Students --</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ $request->student_id == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>

                </form>

                {{-- Success --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>👨‍🎓 Student</th>
                                <th>🏫 Class</th>
                                <th>🎓 Registration Fee</th>
                                <th>1st Instalment</th>
                                <th>2nd Instalment</th>
                                <th>3rd Instalment</th>
                                <th>4th Instalment</th>
                                <th>5th Instalment</th>
                                <th>💰 Paid</th>
                                <th>⏳ Pending</th>
                                <th>📋 Status</th>
                                <th>📅 Payment Date</th>
                                <th>Vouchers</th>
                                <th>⚙️ Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fees as $fee)
                                <tr>
                                    <td class="fw-semibold">{{ $fee->student->name }}</td>
                                    <td>{{ $fee->feeStructure->class->name }}</td>
                                    <td>{{ $fee->registration_fee ? number_format($fee->registration_fee) : '-' }}</td>

                                    <td>{{ $fee->installment_1 ?? '-' }}</td>
                                    <td>{{ $fee->installment_2 ?? '-' }}</td>
                                    <td>{{ $fee->installment_3 ?? '-' }}</td>
                                    <td>{{ $fee->installment_4 ?? '-' }}</td>
                                    <td>{{ $fee->installment_5 ?? '-' }}</td>

                                    <td><span class="badge bg-success">Rs.
                                            {{ number_format($fee->paid_amount ?? 0) }}</span></td>
                                    <td><span class="badge bg-warning text-dark">Rs.
                                            {{ number_format($fee->remaining_amount) }}</span></td>

                                    <td>
                                        @if ($fee->status == 'paid')
                                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>
                                                Paid</span>
                                        @elseif($fee->status == 'partial')
                                            <span class="badge bg-warning text-dark"><i
                                                    class="fas fa-hourglass-half me-1"></i> Partial</span>
                                        @else
                                            <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>
                                                Unpaid</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($fee->payment_date)->format('d M Y') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">

                                            <!-- Pending Voucher -->
                                            <a href="{{ route('voucher.pending', $fee->id) }}"
                                                class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1"
                                                target="_blank">
                                                <i class="fas fa-clock"></i> Pending
                                            </a>

                                            <!-- Submitted Voucher -->
                                            <a href="{{ route('voucher.submitted', $fee->id) }}"
                                                class="btn btn-sm btn-outline-success d-flex align-items-center gap-1"
                                                target="_blank">
                                                <i class="fas fa-file-invoice-dollar"></i> Submitted
                                            </a>

                                        
                                          

                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">

                                            <!-- Edit Button -->
                                            <a href="{{ route('student-fees.edit', $fee->id) }}"
                                                class="btn btn-sm btn-primary d-flex align-items-center gap-1">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            <!-- Delete Button -->
                                            <form action="{{ route('student-fees.trash', $fee->id) }}" method="POST" style="display: inline;"
    onsubmit="return confirm('Are you sure you want to move this record to trash?');">
    @csrf
    <button class="btn btn-sm btn-danger d-flex align-items-center gap-1">
        <i class="fas fa-trash"></i> Delete
    </button>
</form>


                                        </div>
                                    </td>


                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center text-muted">No fee records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- ✅ AJAX to load students when class changes --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const classSelect = document.getElementById('classSelect');
            const studentSelect = document.getElementById('studentSelect');
            const selectedStudentId = "{{ $request->student_id }}";

            // 🔹 Load students dynamically when class changes
            classSelect.addEventListener('change', function() {
                loadStudents(this.value);
            });

            // 🔹 Function to load students via fetch
            function loadStudents(classId) {
                studentSelect.innerHTML = '<option value="">Loading...</option>';

                fetch(`/admin/get-students/${classId}`)
                    .then(res => res.json())
                    .then(data => {
                        studentSelect.innerHTML = '<option value="">-- All Students --</option>';
                        data.forEach(stu => {
                            const selected = (stu.id == selectedStudentId) ? 'selected' : '';
                            studentSelect.innerHTML +=
                                `<option value="${stu.id}" ${selected}>${stu.name}</option>`;
                        });
                    })
                    .catch(() => {
                        studentSelect.innerHTML = '<option value="">Error loading students</option>';
                    });
            }

            // 🔹 Auto-load students if class already selected (after filter)
            if (classSelect.value) {
                loadStudents(classSelect.value);
            }
        });
    </script>
@endsection
