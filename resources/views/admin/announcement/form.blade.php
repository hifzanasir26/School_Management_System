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
            <span> Announcement Management</span>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm float-end">🏠 Home</a>
        </div>

        <div class="form-body">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif
            <div class="card-header">
                <h3 class="card-title">
                    Add Announcement
                </h3>
            </div>

            <!-- Form -->
            <form action="{{ route('announcement.store') }}" method="POST">
                @csrf

                <!-- Academic Year Input -->
                <div class="mb-3">
                    <label for="academic_year" class="form-label">Message</label>
                    <input type="text" class="form-control" id="name" name="message" placeholder="Write Message"
                        required>
                    @error('message')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-3">
                    <label for="class_id" class="form-label">Class (Optional)</label>
                    <select name="class_id" class="form-control">
                        <option value="">All Classes</option>
                        @foreach (\App\Models\Classes::all() as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="academic_year" class="form-label">Broadcast</label>
                    <select name="type" id="" class="form-control">
                        <option value="" disabled selected>Select List</option>
                        <option value="student">student</option>
                        <option value="teacher">teacher</option>
                        <option value="parent">parent</option>
                    </select>
                    @error('type')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
@endsection
