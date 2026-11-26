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

        .form-group label {
            color: black;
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
            <form action="{{ route('student.store') }}" method="POST">
                @csrf
                <div class="row ">
                    <div class="form-group col-md-4">
                        <label for="">Select Academic Year</label>
                        <select name="academic_year_id" class="form-control">
                            <option value="" disabled selected>Select Academic Year</option>
                            @foreach ($academic_years as $academic_year)
                                <option value="{{ $academic_year->id }}">{{ $academic_year->name }}</option>
                            @endforeach
                        </select>
                        @error('academic_year_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="form-group col-md-4">
                        <label for="months">Select Months</label>
                        <select name="months[]" class="form-control" multiple>
                            <option disabled>Select Months</option>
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
                        @error('months')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="form-group col-md-4">
                        <label for="">Admission Date</label>
                        <input type="date" name="admission_date" class="form-control">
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
                            placeholder="Enter Student Name">
                        @error('name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Student's Father Name</label>
                        <input type="text" name="father_name" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Student's Father Name">
                        @error('father_name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Student's Mother Name</label>
                        <input type="text" name="mother_name" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Student's Mother Name">
                        @error('mother_name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div> --}}
                    <div class="form-group col-md-4">
                        <label for="">Select Class</label>
                        <select name="class_id" class="form-control">
                            <option value="" disabled selected>Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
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
                        <input type="date" name="dob" class="form-control" id="exampleInputEmail">
                        @error('dob')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Mobile Number</label>
                        <input type="text" name="mobno" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Mobile Number">
                        @error('mobno')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="cnic">CNIC</label>
                        <input type="text" name="cnic" class="form-control" id="cnic"
                            placeholder="Enter CNIC (e.g. 35202-1234567-8)">
                        @error('cnic')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="row">

             <div class="form-group col-md-4">
    <label for="batch">Select Batch</label>
    <select name="batch" id="batch" class="form-control" disabled>
        <option value="" selected disabled>Select Class First</option>
    </select>
    @error('batch')
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>



                    <div class="form-group col-md-4">
                        <label for="decided_fee">Decided Fee</label>
                        <input type="number" step="0.01" name="decided_fee" class="form-control"
                            placeholder="Enter Decided Fee (e.g. 20000)">
                        @error('decided_fee')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Email Address</label>
                        <input type="text" name="email" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Email Address">
                        @error('email')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                  
                </div>

                <div class="row">
                      <div class="form-group col-md-4">
                        <label for="exampleInputEmail">Create Password</label>
                        <input type="text" name="password" class="form-control" id="exampleInputEmail"
                            placeholder="Enter Password">
                        @error('password')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Add Student</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.querySelector('input[name="email"]');
            const errorMsg = document.createElement('p');
            errorMsg.classList.add('text-danger');
            emailInput.parentNode.appendChild(errorMsg);

            emailInput.addEventListener('blur', function() {
                const email = emailInput.value.trim();

                if (email === "") {
                    errorMsg.textContent = "";
                    return;
                }

                fetch("{{ route('check.email') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            email
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.exists) {
                            errorMsg.textContent = "⚠ This email is already registered!";
                            emailInput.classList.add('is-invalid');
                        } else {
                            errorMsg.textContent = "";
                            emailInput.classList.remove('is-invalid');
                        }
                    })
                    .catch(err => console.error("Error checking email:", err));
            });
        });
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const classSelect = document.querySelector('select[name="class_id"]');
    const batchSelect = document.getElementById('batch');

    classSelect.addEventListener('change', function () {
        const classId = this.value;

        if (!classId) return;

        // Disable while loading
        batchSelect.disabled = true;
        batchSelect.innerHTML = '<option>Loading...</option>';

        fetch(`/admin/timetable/get-batches/${classId}`)
            .then(response => response.json())
            .then(batches => {
                batchSelect.innerHTML = '<option value="" disabled selected>Select Batch</option>';
                batches.forEach(batch => {
                    batchSelect.innerHTML += `<option value="${batch}">${batch}</option>`;
                });
                batchSelect.disabled = false;

                if (batches.length === 0) {
                    batchSelect.innerHTML = '<option value="">No batches found</option>';
                }
            })
            .catch(err => {
                console.error(err);
                batchSelect.innerHTML = '<option value="">Error loading batches</option>';
            });
    });
});
</script>

@endsection
