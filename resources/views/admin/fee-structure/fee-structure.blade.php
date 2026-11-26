@extends('admin.layout')

@section('customCss')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            /* max-width: 1000px; */
            margin: 20px;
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
            font-weight: 500;
        }

        .form-header a:hover {
            background: #f1f1f1;
        }

        .form-control {
            border-radius: 4px;
            box-shadow: none !important;
            border: 1px solid #ddd;
        }

        .form-label {
            font-weight: 500;
        }

        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 4px;
            padding: 10px 20px;
            font-size: 15px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .card-footer {
            padding: 15px;
            background: #f9f9f9;
            text-align: right;
            border-top: 1px solid #eee;
        }
    </style>
@endsection

@section('content')
    <div class="form-container">
        <!-- Header -->
        <div class="form-header">
            <span>Add Fee Structure</span>
            <a href="{{ route('admin.dashboard') }}">🏠 Home</a>
        </div>

        <div class="form-body p-4">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('fee-structure.store') }}" method="POST">
                @csrf

                <div class="row mb-4">
                    <!-- Academic Year -->
                    <div class="form-group col-md-4">
                        <label for="">Select Academic Year</label>
                        <select name="academic_year_id" class="form-control" required>
                            <option value="" disabled selected>Select Academic Year</option>
                            @foreach ($academic_years as $academic_year)
                                <option value="{{ $academic_year->id }}">{{ $academic_year->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- <div class="form-group col-md-4">
                        <label for="month">Select Month</label>
                        <select name="month" id="month" class="form-control" required>
                            <option value="" disabled selected>Select Month</option>
                            <option value="January">January</option>
                            <option value="February">February</option>
                            <option value="March">March</option>
                            <option value="April">April</option>
                            <option value="May">May</option>
                            <option value="June">June</option>
                            <option value="July">July</option>
                            <option value="August">August</option>
                            <option value="September">September</option>
                            <option value="October">October</option>
                            <option value="November">November</option>
                            <option value="December">December</option>
                        </select>
                    </div> --}}



                    <!-- Class -->
                    <div class="form-group col-md-4">
                        <label for="">Select Class</label>
                        <select name="class_id" class="form-control" required>
                            <option value="" disabled selected>Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- <div class="form-group col-md-4">
                        <label for="">Select Fee Head</label>
                        <select name="fee_head_id" class="form-control" required>
                            <option value="" disabled selected>Select Fee Head</option>
                            @foreach ($fee_heads as $fee_head)
                                <option value="{{ $fee_head->id }}">{{ $fee_head->name }}</option>
                            @endforeach
                        </select>
                    </div> --}}

                    <!-- Fee Head -->
                     <div class="form-group col-md-4">
                        <label for="">Select Student</label>
                        <select name="student_id" id="student_id" class="form-control" required>
                            <option value="" disabled selected>Select Student</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" data-phone="{{ $student->mobno }}"
                                    data-fee="{{ $student->decided_fee }}">
                                    {{ $student->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <!-- Student Section -->
                <div class="row mb-4">


                   

                    <div class="form-group col-md-4">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" class="form-control" readonly placeholder="Student Phone">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="decided_fee">Student Decided Fee</label>
                        <input type="number" id="decided_fee" class="form-control" readonly
                            placeholder="Student Decided Fee">
                    </div>

                    {{-- <div class="form-group">
                        <label for="months">Select Months</label>
                        <select id="months" name="month" class="form-control">
                            <!-- JS yaha months add karega -->
                        </select>
                    </div> --}}



                </div>

                <!-- Total Fee -->
                <div class="form-group mb-3">
                    <label for="total_amount" class="form-label">Total Course Fee</label>
                    <input type="number" step="0.01" name="total_amount" id="total_amount" class="form-control"
                        placeholder="Enter Total Course Fee" required>
                </div>

                <!-- Submit Button -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Add Fee Structure</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script for auto-fill -->
    <script>
        document.getElementById('student_id').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const phone = selected.getAttribute('data-phone');
            const fee = selected.getAttribute('data-fee');
            document.getElementById('phone').value = phone || '';
            document.getElementById('decided_fee').value = fee || '';
        });
    </script>
    {{-- <script>
        document.getElementById('student_id').addEventListener('change', function() {
            const studentId = this.value;
            const monthSelect = document.getElementById('months');
            monthSelect.innerHTML = ''; // Clear old options
            monthSelect.size = 4; // dropdown height visible banayega


            if (studentId) {
                fetch(`/get-student-months/${studentId}`)
                    .then(response => response.json())
                    .then(months => {
                        if (months.length > 0) {
                            months.forEach(month => {
                                const option = document.createElement('option');
                                option.value = month;
                                option.textContent = month;
                                monthSelect.appendChild(option);
                            });
                        } else {
                            const opt = document.createElement('option');
                            opt.textContent = 'No months found';
                            monthSelect.appendChild(opt);
                        }
                    })
                    .catch(error => console.error('Error loading months:', error));
            }
        });
    </script> --}}
@endsection
