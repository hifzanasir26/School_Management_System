@extends('admin.layout')

@section('customCss')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .form-header {
            background: #007bff;
            color: #fff;
            padding: 15px 20px;
            font-size: 18px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-header a {
            background: #fff;
            color: #007bff;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 4px;
            padding: 10px 20px;
            font-size: 15px;
            font-weight: 500;
        }
    </style>
@endsection

@section('content')
    <div class="form-container">
        <div class="form-header">
            <span>Edit Fee Structure</span>
            <a href="{{ route('admin.dashboard') }}">🏠 Home</a>
        </div>

        <div class="form-body p-4">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            <form action="{{ route('fee-structure.update', $fee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <div class="form-group col-md-4">
                        <label>Select Academic Year</label>
                        <select name="academic_year_id" class="form-control">
                            @foreach ($academic_years as $academic_year)
                                <option value="{{ $academic_year->id }}"
                                    {{ $fee->academic_year_id == $academic_year->id ? 'selected' : '' }}>
                                    {{ $academic_year->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="month">Select Month</label>
                        <select name="month" id="month" class="form-control" required>
                            @php
                                $months = [
                                    'January',
                                    'February',
                                    'March',
                                    'April',
                                    'May',
                                    'June',
                                    'July',
                                    'August',
                                    'September',
                                    'October',
                                    'November',
                                    'December',
                                ];
                            @endphp
                            <option value="" disabled>Select Month</option>
                            @foreach ($months as $m)
                                <option value="{{ $m }}" {{ $fee->month == $m ? 'selected' : '' }}>
                                    {{ $m }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="form-group col-md-4">
                        <label>Select Class</label>
                        <select name="class_id" class="form-control">
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" {{ $fee->class_id == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- <div class="form-group col-md-4">
                        <label>Select Fee Head</label>
                        <select name="fee_head_id" class="form-control">
                            @foreach ($fee_heads as $fee_head)
                                <option value="{{ $fee_head->id }}"
                                    {{ $fee->fee_head_id == $fee_head->id ? 'selected' : '' }}>
                                    {{ $fee_head->name }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="form-group col-md-4">
                        <label>Select Student</label>
                        <select name="student_id" id="student_id" class="form-control" required>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" data-phone="{{ $student->mobno }}"
                                    data-fee="{{ $student->decided_fee }}"
                                    {{ $fee->student_id == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Student Selection -->
                <div class="row mb-4">
                    

                    <div class="form-group col-md-4">
                        <label>Phone Number</label>
                        <input type="text" id="phone" class="form-control" readonly
                            value="{{ $fee->student->mobno ?? '' }}">
                    </div>

                    <div class="form-group col-md-4">
                        <label>Decided Fee</label>
                        <input type="text" id="decided_fee" class="form-control" readonly
                            value="{{ $fee->student->decided_fee ?? '' }}">
                    </div>
                </div>

                <div class="form-group">
                    <label>Total Fee Amount</label>
                    <input type="number" name="total_amount" class="form-control" placeholder="Enter total course fee"
                        value="{{ old('total_amount', $fee->total_amount) }}" required>
                </div>

                <div class="card-footer text-end mt-3">
                    <button type="submit" class="btn btn-primary">Update Fee Structure</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('student_id').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const phone = selected.getAttribute('data-phone');
            const fee = selected.getAttribute('data-fee');
            document.getElementById('phone').value = phone || '';
            document.getElementById('decided_fee').value = fee || '';
        });
    </script>
@endsection
