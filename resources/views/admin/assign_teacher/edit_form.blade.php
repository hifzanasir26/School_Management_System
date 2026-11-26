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
            <span> Update Assign Teacher</span>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm float-end">🏠 Home</a>
        </div>

        <div class="form-body">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{route('assign-teacher.update', $assign_teacher->id)}}" method="POST">
                @csrf

                <!-- Academic Year Input -->
                <div class="mb-3">
                    <select class="form-control" name="class_id" id="class_id">
                        <option value="" disabled selected>Select Class</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{$class->id == $assign_teacher->class_id ? 'selected' : ''}}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>
                {{-- <div class="form-group">
                    <select name="subject_id" id="subject_id" class="form-control">
                        <option value="" disabled selected>Select Subject</option>
                        @foreach ($subjects as $subject)
                            <option value="{{$subject->subject->id}}" {{$subject->subject->id == $assign_teacher->subject_id ? 'selected' : ''}}>{{$subject->subject->name}}</option>
                        @endforeach
                    </select>
                </div>
                @error('subject_id')
                    <p class="text-danger">{{ $message }}</p>
                @enderror --}}

                <div class="mb-3">
                    <select class="form-control" name="teacher_id">
                        <option value="" disabled selected>Select Teacher</option>
                       @foreach ($teachers as $teacher)
    <option value="{{ $teacher->id }}" {{ $teacher->id == $assign_teacher->teacher_id ? 'selected' : '' }}>
        {{ $teacher->name }}
    </option>
@endforeach

                    </select>
                    @error('teacher_id')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
{{-- @section('customJs')
<script>
    $('#class_id').change(function() {
        const class_id = $(this).val();

        // Subject dropdown ko pehle empty kar do
        $('#subject_id').empty().append('<option value="" disabled selected>Select Subject</option>');

        $.ajax({
            url: "{{ route('findSubject') }}",
            type: "GET",
            data: { class_id },
            dataType: "json",
            success: function(response) {
                $('#subject_id').find('option').not(":first").remove();
                $.each(response.subjects, (key, item) => {
                    $('#subject_id').append(`
                        <option value="${item.subject_id}">${item.subject.name}</option>
                    `);
                });
            }
        });
    });
</script>
@endsection --}}

@endsection
