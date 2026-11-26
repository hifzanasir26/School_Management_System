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
            <span> Manage Subject</span>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm float-end">🏠 Home</a>
        </div>

        <div class="form-body">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('subject.update', $subject->id) }}" method="POST">
                @csrf

                <!-- Academic Year Input -->
                <div class="mb-3">
                    <label for="academic_year" class="form-label">Subject Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter Subject Name"
                        required value="{{$subject->name}}">
                    @error('name')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-3">
                    <label for="academic_year" class="form-label">Type</label>
                    <select name="type" id="" class="form-control">
                        <option value="">Select Type</option>
                        <option value="theory" {{$subject->type == 'theory' ? 'selected' : ''}}>Theory</option>
                        <option value="practical {{$subject->type == 'practical' ? 'selected' : ''}}">Paractical</option>
                    </select>

                    @error('name')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Update Subject</button>
            </form>
        </div>
    </div>
@endsection
