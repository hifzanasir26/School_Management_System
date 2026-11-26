@extends('admin.layout')

@section('content')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            padding: 20px 30px;
        }

        .form-header {
            background: #007bff;
            color: white;
            padding: 14px;
            border-radius: 8px 8px 0 0;
            font-weight: 600;
            text-align: center;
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
    </style>

    <div class="form-container">
        <div class="form-header">
            Edit Timetable
        </div>

        @if (Session::has('success'))
            <div class="alert alert-success mt-3">{{ Session::get('success') }}</div>
        @endif

        <form action="{{ route('timetable.update', $timetable->id) }}" method="POST">
            @csrf
            @method('PUT')


            <div class="mb-3">
                <label>Select Class</label>
                <select name="class_id" class="form-control" required>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ $timetable->class_id == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Select Batch</label>
                <select name="batch" class="form-control" required>
                    @foreach ($batches as $batch)
                        <option value="{{ $batch }}" {{ $timetable->batch == $batch ? 'selected' : '' }}>
                            {{ $batch }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Select Day</label>
                <select name="day_id" class="form-control" required>
                    @foreach ($days as $day)
                        <option value="{{ $day->id }}" {{ $timetable->day_id == $day->id ? 'selected' : '' }}>
                            {{ $day->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Start Time</label>
                    <input type="time" name="start_time" class="form-control" value="{{ $timetable->start_time }}"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>End Time</label>
                    <input type="time" name="end_time" class="form-control" value="{{ $timetable->end_time }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Room No</label>
                <input type="text" name="room_no" class="form-control" value="{{ $timetable->room_no }}">
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">Update Timetable</button>
                <a href="{{ route('timetable.read') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
