@extends('admin.layout')

@section('customCss')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container,
        .card {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        }

        .form-header {
            background: #007bff;
            color: #fff;
            padding: 14px 20px;
            font-size: 18px;
            font-weight: 600;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-body {
            padding: 20px;
        }

        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 4px;
            padding: 8px 18px;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-danger {
            border-radius: 4px;
        }

        .btn-light {
            border-radius: 4px;
        }
    </style>
@endsection

@section('content')
    <div class="form-container">
        <!-- Header -->
        <div class="form-header ">
            <span> Change Password</span>
            <a href="{{ route('student.dashboard') }}" class="btn btn-light btn-sm float-end">🏠 Home</a>
        </div>

        <div class="form-body">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif
            @if (Session::has('error'))
                <div class="alert alert-danger">
                    {{ Session::get('error') }}
                </div>
            @endif
            <div class="card-header">
                <h3 class="card-title">Update Password</h3>
            </div>

            <!-- Form -->
            <form action="{{ route('student.updatePassword') }}" method="POST">
                @csrf

                <!-- Academic Year Input -->
               <div class="row">
                 <div class="mb-3" class="form-group col-md-4">
                    <label for="academic_year" class="form-label">Old Password</label>
                    <input type="password" class="form-control" id="exampleInputEmail" name="old_password"
                        placeholder="Enter Old Password" required>
                    @error('old_password')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>
                <div class="mb-3" class="form-group col-md-4">
                    <label for="academic_year" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="exampleInputEmail" name="new_password"
                        placeholder="Enter New Password" required>
                    @error('new_password')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>
                <div class="mb-3" class="form-group col-md-4">
                    <label for="academic_year" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="exampleInputEmail" name="password_confirmation"
                        placeholder="Enter Confirm Password" required>
                    @error('password_confirmation')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>
               </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Change Password</button>
            </form>
        </div>
    </div>
@endsection
