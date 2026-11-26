<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Reset Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Reset Password</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.password.update') }}" method="POST">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" value="{{ $email }}" required>

                        <label class="mt-3">New Password:</label>
                        <input type="password" name="password" class="form-control" required>

                        <label class="mt-3">Confirm Password:</label>
                        <input type="password" name="password_confirmation" class="form-control" required>

                        <button class="btn btn-primary mt-3 w-100">Reset Password</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
