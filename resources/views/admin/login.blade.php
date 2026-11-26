<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>School Management System - Admin Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles -->
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border-radius: 1.5rem;
            overflow: hidden;
        }
        .login-left {
            background: url("https://img.freepik.com/free-vector/education-pattern_1284-4216.jpg") no-repeat center center;
            background-size: cover;
        }
        .login-right {
            padding: 40px;
        }
        .brand-logo {
            width: 70px;
            margin-bottom: 15px;
        }
        .btn-primary {
            background-color: #4e73df;
            border: none;
        }
        .btn-primary:hover {
            background-color: #224abe;
        }
        h3 {
            font-weight: 700;
            color: #224abe;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg login-card">
                <div class="row g-0">
                    
                    <!-- Left side (Image/Design) -->
                    <div class="col-md-6 d-none d-md-block login-left"></div>
                    
                    <!-- Right side (Form) -->
                    <div class="col-md-6 bg-white login-right">
                        <div class="text-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="School Logo" class="brand-logo">
                            <h3>School LMS</h3>
                            <p class="text-muted">Admin Login</p>
                        </div>

                        {{-- Success/Error Messages --}}
                        @if (Session::get('success'))
                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif
                        @if (Session::get('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif

                        <form method="POST" action="{{ route('admin.authenticate') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}">
                                @error('email')
                                    <p class="text-danger small">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter password">
                                @error('password')
                                    <p class="text-danger small">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <div class="text-center mt-3">
<a href="{{ route('admin.password.request') }}" class="small">Forgot Password?</a>
                        </div>
                        <div class="text-center mt-2">
                            <a href="#" class="small text-decoration-none">Back to School Website</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
