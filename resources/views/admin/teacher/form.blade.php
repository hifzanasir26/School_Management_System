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
    .form-group label{
        color: black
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
        <span>Add Teacher</span>
        <a href="{{ route('admin.dashboard') }}">🏠 Home</a>
    </div>

    <div class="form-body p-4">
        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('teacher.store') }}" method="POST">
            @csrf
          

            <!-- Months -->
            <div class="row">
              <div class="form-group col-md-6">
                <label for="exampleInputEmail">Teacher Name</label>
                <input type="text" name="name" class="form-control" id="exampleInputEmail" placeholder="Enter Teacher Name">
                 @error('name')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail">Teacher's Father Name</label>
                <input type="text" name="father_name" class="form-control" id="exampleInputEmail" placeholder="Enter Teacher's Father Name">
                 @error('father_name')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
              </div>
              {{-- <div class="form-group col-md-4">
                <label for="exampleInputEmail">Teacher's Mother Name</label>
                <input type="text" name="mother_name" class="form-control" id="exampleInputEmail" placeholder="Enter Teacher's Mother Name">
                 @error('mother_name')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
              </div> --}}
        

            </div>

             <div class="row">
              <div class="form-group col-md-4">
                <label for="exampleInputEmail">Date Of Birth</label>
                <input type="date" name="dob" class="form-control" id="exampleInputEmail" >
                 @error('dob')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
              </div>
              <div class="form-group col-md-4">
                <label for="exampleInputEmail">Mobile Number</label>
                <input type="text" name="mobno" class="form-control" id="exampleInputEmail" placeholder="Enter Mobile Number">
                 @error('mobno')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
              </div>
                    <div class="form-group col-md-4">
    <label for="exampleInputEmail">CNIC</label>
    <input type="text" name="cnic" class="form-control" id="exampleInputEmail" placeholder="Enter CNIC">
    @error('cnic')
        <p class="text-danger">{{$message}}</p>
    @enderror
</div>
            </div>

             <div class="row">
              <div class="form-group col-md-4">
                <label for="exampleInputEmail">Email Address</label>
                <input type="text" name="email" class="form-control" id="exampleInputEmail" placeholder="Enter Email Address">
                 @error('email')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
              </div>
              <div class="form-group col-md-4">
                <label for="exampleInputEmail">Create Password</label>
                <input type="text" name="password" class="form-control" id="exampleInputEmail" placeholder="Enter Password">
                 @error('password')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
              </div>
            </div>

            <!-- Submit Button -->
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Add Teacher</button>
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
@endsection
