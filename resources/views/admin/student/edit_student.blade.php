@extends('admin.layout')

@section('customCss')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            max-width: 1200px;
            margin: 20px auto;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        /* Header */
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

        /* Inputs */
        .form-control {
            border-radius: 4px;
            box-shadow: none !important;
            border: 1px solid #ddd;
        }

        .form-label {
            font-weight: 500;
        }

        /* Button */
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
            <span>Add Student</span>
            <a href="{{ route('admin.dashboard') }}">🏠 Home</a>
        </div>

        <div class="form-body p-4">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('student.update', $student->id) }}" method="POST">
                @csrf
                <div class="row mb-4">
                    <div class="form-group col-md-4">
                        <label for="">Select Academic Year</label>
                        <select name="academic_year_id" class="form-control">
                            <option value="" disabled selected>Select Academic Year</option>
                            @foreach ($academic_years as $academic_year)
                                <option value="{{ $academic_year->id }}"
                                    {{ $academic_year->id == $student->academic_year_id ? 'selected' : '' }}>
                                    {{ $academic_year->name }}</option>
                            @endforeach
                        </select>
                        @error('academic_year_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    

                    <div class="form-group col-md-4">
                        <label for="months">Select Months</label>
                        <select name="months[]" class="form-control" multiple>
                            @php
                                $selectedMonths = json_decode($student->months, true) ?? [];
                            @endphp
                            <option disabled>Select Months</option>
                            @foreach (['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $month)
                                <option value="{{ $month }}"
                                    {{ in_array($month, $selectedMonths) ? 'selected' : '' }}>
                                    {{ $month }}
                                </option>
                            @endforeach
                        </select>
                        @error('months')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="form-group col-md-4">
                        <label for="">Admission Date</label>
                        <input type="date" name="admission_date" class="form-control"
                            value="{{ old('admission_date', $student->admission_date) }}">
                        @error('admisssion_date')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror

                    </div>
                </div>

                <!-- Months -->
                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Student Name</label>
                        <input type="text" name="name" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Student Name" value="{{ old('name', $student->name) }}">
                        @error('name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Student's Father Name</label>
                        <input type="text" name="father_name" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Student's Father Name"
                            value="{{ old('father_name', $student->father_name) }}">
                        @error('father_name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Student's Mother Name</label>
                        <input type="text" name="mother_name" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Student's Mother Name"
                            value="{{ old('mother_name', $student->mother_name) }}">
                        @error('mother_name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div> --}}
                  <div class="form-group col-md-4">
                        <label for="">Select Class</label>
                        <select name="class_id" class="form-control">
                            <option value="" disabled selected>Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ $class->id == $student->class_id ? 'selected' : '' }}>{{ $class->name }}</option>
                            @endforeach
                        </select>
                        @error('class_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Date Of Birth</label>
                        <input type="date" name="dob" class="form-control" id="exampleInputEmail"
                            value="{{ old('dob', $student->dob) }}">
                        @error('dob')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Mobile Number</label>
                        <input type="text" name="mobno" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Mobile Number" value="{{ old('mobno', $student->mobno) }}">
                        @error('mobno')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                      <div class="form-group col-md-4">
                        <label for="cnic">CNIC</label>
                        <input type="text" name="cnic" class="form-control" id="cnic"
                            placeholder="Enter CNIC (e.g. 35202-1234567-8)" value="{{ old('cnic', $student->cnic) }}">
                        @error('cnic')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    

                </div>

                <div class="row">
                    <div class="form-group col-md-4">
    <label for="batch">Select Batch</label>
    <select name="batch" id="batch" class="form-control">
        <option value="" disabled>Select Batch</option>
        @foreach($batches as $batch)
            <option value="{{ $batch }}" {{ $batch == $student->batch ? 'selected' : '' }}>
                {{ $batch }}
            </option>
        @endforeach
    </select>
    @error('batch')
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>

                    <div class="form-group col-md-4">
                        <label for="decided_fee">Decided Fee</label>
                        <input type="number" step="0.01" name="decided_fee" class="form-control"
                            placeholder="Enter Decided Fee" value="{{ old('decided_fee', $student->decided_fee) }}">
                        @error('decided_fee')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Email Address</label>
                        <input type="text" name="email" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Email Address" value="{{ old('email', $student->email) }}">
                        @error('email')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Submit Button -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update Student</button>
                </div>
            </form>
        </div>
    </div>
@endsection
