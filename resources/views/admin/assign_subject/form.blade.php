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
            <span> Add Assign Subject</span>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm float-end">🏠 Home</a>
        </div>

        <div class="form-body">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('assign-subject.store') }}" method="POST">
                @csrf

                <!-- Academic Year Input -->
                <div class="mb-3">
                   <select class="form-control" name="class_id">
                    <option value="" disabled selected>Select Class</option>
                    @foreach ($classes as $class)
                    <option value="{{$class->id}}">{{$class->name}}</option>
                        
                    @endforeach
                   </select>
                    @error('class_id')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>
               @foreach ($subjects as $subject)
                  <div class="form-check">
                    <input type="checkbox" id="subject.{{$subject->id}}" name="subject_id[]" class="" value="{{$subject->id}}">
                    <label for="subject.{{$subject->id}}">{{$subject->name}}</label>
                </div>  
               @endforeach
                @error('subject_id')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
@endsection
