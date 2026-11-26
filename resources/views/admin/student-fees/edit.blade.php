@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i> Edit Student Fee</h4>
            </div>


            <div class="card-body p-4">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('student-fees.update', $fee->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Student --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fas fa-user-graduate me-1"></i> Select Student</label>
                        <select name="student_id" class="form-select shadow-sm" disabled>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ $fee->student_id == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }}
                                    @if (!empty($student->mobno))
                                        ({{ $student->mobno }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Student cannot be changed.</small>
                    </div>

                    {{-- Class --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fas fa-school me-1"></i> Select Class</label>
                        <select name="class_id" class="form-select shadow-sm" disabled>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ $fee->student->class_id == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }} 
                                </option>  
                            @endforeach
                        </select>

                        <small class="text-muted">Class cannot be changed.</small>
                    </div>

                    {{-- Fee Summary --}}
                    <div id="fee-info" class="alert alert-info shadow-sm">
                        <h6 class="mb-2"><i class="fas fa-info-circle me-1"></i> Fee Details</h6>
                        <ul class="list-unstyled mb-0">
                            <li><strong>Course Full Fee:</strong> Rs. {{ $fee->course_full_fee }}</li>
                            <li><strong>Student Decided Fee:</strong> Rs. {{ $fee->student_decided_fee }}</li>
                            <li><strong>Discount:</strong> Rs. {{ $fee->discount ?? 0 }}</li>
                            <li><strong>Paid:</strong> Rs. {{ $fee->paid_amount }}</li>
                            <li><strong>Remaining:</strong> Rs. {{ $fee->remaining_amount }}</li>
                        </ul>
                    </div>

                    {{-- Discount --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fas fa-percent me-1"></i> Discount (Rs.)</label>
                        <input type="number" name="discount" class="form-control shadow-sm"
                            value="{{ $fee->discount ?? 0 }}" readonly>
                        <small class="text-muted">Discount cannot be modified once added.</small>
                    </div>

                    {{-- Registration Fee --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-receipt me-1"></i> Registration Fee (Rs.)
                        </label>
                        <input type="number" name="registration_fee" class="form-control shadow-sm" step="0.01"
                            value="{{ $fee->registration_fee }}">
                    </div>

                    {{-- Last Installment Editable --}}
                    @php
                        $lastInstallment = null;
                        for ($i = 5; $i >= 1; $i--) {
                            if (!empty($fee->{"installment_$i"})) {
                                $lastInstallment = $i;
                                break;
                            }
                        }
                    @endphp

                    @if ($lastInstallment)
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="fas fa-coins me-1"></i> Update Installment
                                {{ $lastInstallment }} (Rs.)</label>
                            <input type="number" name="installment_{{ $lastInstallment }}" class="form-control shadow-sm"
                                step="0.01" value="{{ $fee->{"installment_$lastInstallment"} }}">
                            <small class="text-muted">Only last filled installment is editable.</small>
                        </div>
                    @endif

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg shadow">
                            <i class="fas fa-save me-2"></i> Update Fee
                        </button>
                    </div>

                </form>

            </div>
        </div>


    </div>
@endsection
