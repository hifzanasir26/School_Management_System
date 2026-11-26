<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Teacher Login - School Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles -->
    <style>
        body {
            background: linear-gradient(135deg, #6f42c1 0%, #4a148c 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .login-card {
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.25);
        }
        .login-left {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            padding: 30px;
        }
        .login-left img {
            max-width: 80%;
            animation: float 3s ease-in-out infinite;
            margin-bottom: 20px;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .login-right {
            padding: 40px;
            background: white;
        }
        .btn-primary {
            background-color: #6f42c1;
            border: none;
            transition: all 0.3s ease-in-out;
        }
        .btn-primary:hover {
            background-color: #4a148c;
            transform: translateY(-2px);
            box-shadow: 0px 4px 12px rgba(74, 20, 140, 0.4);
        }
        h3 {
            font-weight: 700;
            color: #4a148c;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card login-card">
                <div class="row g-0">
                    
                    <!-- Left side (Teacher Icon + Illustration) -->
                    <div class="col-md-6 login-left d-none d-md-flex">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Teacher Icon">
                        {{-- <img src="https://cdn3d.iconscout.com/3d/premium/thumb/teacher-explaining-lesson-6078224-4991165.png" alt="Teacher Illustration"> --}}
                    </div>
                    
                    <!-- Right side (Form Only) -->
                    <div class="col-md-6 login-right">
                        <div class="text-center">
                            <h3>Teacher Portal</h3>
                            <p class="text-muted">Sign in to your account</p>
                        </div>

                        {{-- Success/Error Messages --}}
                        @if (Session::get('success'))
                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif
                        @if (Session::get('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif

                        <form method="POST" action="{{ route('teacher.authenticate') }}">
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
    <a href="{{ route('teacher.password.request') }}">Forgot Password?</a>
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
