<!DOCTYPE html>
<html>
<head>
    <title>Welcome to School</title>
    <style>
        body { font-family: Arial; }
        .btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
    </style>
</head>
<body>
    <h2>Assalam-o-Alaikum, {{ $student->name }}!</h2>
    <p>Your account has been created.</p>

    {{-- <p><strong>Student ID:</strong> <code>{{ $student->admission_no }}</code></p> --}}
    <p><strong>Password:</strong> <code>{{ $plainPassword }}</code></p>

    <p><a href="{{ url('/student/login') }}" class="btn">Login Now</a></p>

    <small><i>Change password after first login.</i></small>
</body>
</html>