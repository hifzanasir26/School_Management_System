<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin - Forgot Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Forgot Password</h4>
                </div>

                <div class="card-body">

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form action="{{ route('admin.password.email') }}" method="POST">
                        @csrf

                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" required>

                        <button class="btn btn-primary mt-3 w-100">Send Reset Link</button>
                    </form>

                    <div class="text-center mt-2">
                        <a href="{{ route('admin.login') }}">Back to Login</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
