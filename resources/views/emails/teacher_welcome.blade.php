<!DOCTYPE html>
<html>
<head>
    <title>Teacher Login Details</title>
    <style>
        body { font-family: Arial; }
        .btn { background: #28a745; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <h2>Assalam-o-Alaikum, {{ $teacher->name }}!</h2>
    <p>You have been registered as a <strong>Teacher</strong>.</p>

    {{-- <p><strong>Teacher ID:</strong> <code>{{ $teacher->admission_no }}</code></p> --}}
    <p><strong>Password:</strong> <code>{{ $plainPassword }}</code></p>

    <p>
        <a href="{{ url('/teacher/login') }}" class="btn">Login to Teacher Panel</a>
    </p>

    <small><i>Please change your password after first login.</i></small>
</body>
</html>