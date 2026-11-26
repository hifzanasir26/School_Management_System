<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>School Management System - Student Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles -->
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
        }
        .login-left {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .login-left img {
            max-width: 70%;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }
        .login-right {
            padding: 40px;
            background: white;
        }
        .brand-logo {
            width: 80px;
            margin-bottom: 15px;
        }
        .btn-primary {
            background-color: #4e73df;
            border: none;
            transition: all 0.3s ease-in-out;
        }
        .btn-primary:hover {
            background-color: #224abe;
            transform: translateY(-2px);
            box-shadow: 0px 4px 10px rgba(34, 74, 190, 0.4);
        }
        h3 {
            font-weight: 700;
            color: #224abe;
        }
        .small a {
            color: #4e73df;
            text-decoration: none;
        }
        .small a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card login-card">
                <div class="row g-0">
                    
                    <!-- Left side (Multiple Icons/Images) -->
                    <div class="col-md-6 login-left d-none d-md-flex">
                        <img src="https://cdn-icons-png.flaticon.com/512/2995/2995620.png" alt="Books Icon">
                    </div>
                    
                    <!-- Right side (Form) -->
                    <div class="col-md-6 login-right">
                        <div class="text-center">
                            <h3>Student Portal</h3>
                            <p class="text-muted">Sign in to continue</p>
                        </div>

                        {{-- Success/Error Messages --}}
                        @if (Session::get('success'))
                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif
                        @if (Session::get('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif

                        <form method="POST" action="{{ route('student.authenticate') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}" required>
                                @error('email')
                                    <p class="text-danger small">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                                @error('password')
                                    <p class="text-danger small">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <div class="text-center mt-3 small">
    <a href="{{ route('student.password.request') }}">Forgot Password?</a>
</div>
                        <div class="text-center mt-2 small">
                            <a href="{{ url('/') }}">Back to School Website</a>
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
