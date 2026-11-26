<!DOCTYPE html>
<html>
<head>
    <title>Student - Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .card {
            border-radius: 1.5rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            max-width: 420px;
            width: 100%;
        }
        .btn-primary {
            background: #4e73df;
            border: none;
        }
        .btn-primary:hover {
            background: #224abe;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <div class="card">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">Forgot Password?</h3>
                    <p class="text-muted text-center">Enter your email to reset password</p>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('student.password.email') }}">
                        @csrf
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" 
                                   placeholder="Email Address" value="{{ old('email') }}" required>
                            @error('email') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('student.login') }}" class="text-decoration-none">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>