@extends('admin.layout')

@section('customCss')
<style>
    body {
        background: #f1f3f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-container {
        max-width: 900px;
        margin: 40px auto;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
    }

    .form-header {
        background: #007bff;
        color: #fff;
        padding: 14px 20px;
        font-size: 18px;
        font-weight: 600;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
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

    .add-slot {
        background: #28a745;
        border: none;
        border-radius: 4px;
        padding: 4px 10px;
        color: white;
        font-size: 13px;
    }

    .slot-row td {
        vertical-align: middle;
    }

    .extra-slot {
        background-color: #f9f9f9;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <div class="form-header">
        <span>Add Timetable</span>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">🏠 Home</a>
    </div>

    <div class="form-body">
        @if (Session::has('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <form action="{{ route('timetable.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Select Class</label>
                <select class="form-control" name="class_id" id="class_id" required>
                    <option value="" disabled selected>Select Class</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
                @error('class_id')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
    <label>Select Batch</label>
    <select class="form-control" name="batch" required>
        <option value="" disabled selected>Select Batch</option>
        <option value="First Batch">First Batch</option>
        <option value="Second Batch">Second Batch</option>
        <option value="Third Batch">Third Batch</option>
        <option value="Fourth Batch">Fourth Batch</option>
    </select>
    @error('batch')
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>


            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:20%">Day</th>
                        <th style="width:20%">Start Time</th>
                        <th style="width:20%">End Time</th>
                        <th style="width:20%">Room No</th>
                        {{-- <th style="width:20%">Action</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach ($days as $day)
                    <tr class="slot-row" id="day-row-{{ $day->id }}">
                        <td rowspan="1" class="day-name">
                            <strong>{{ $day->name }}</strong>
                            <input type="hidden" name="timetable[{{ $day->id }}][0][day_id]" value="{{ $day->id }}">
                        </td>
                        <td><input type="time" name="timetable[{{ $day->id }}][0][start_time]" class="form-control"></td>
                        <td><input type="time" name="timetable[{{ $day->id }}][0][end_time]" class="form-control"></td>
                        <td><input type="text" name="timetable[{{ $day->id }}][0][room_no]" class="form-control" placeholder="Room No"></td>
                        {{-- <td><button type="button" class="add-slot" data-day="{{ $day->id }}">+ Add</button></td> --}}
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end">
                <button type="submit" class="btn btn-primary mt-2">Save Timetable</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-slot')) {
            let dayId = e.target.dataset.day;
            let tableRow = document.getElementById('day-row-' + dayId);
            let index = tableRow.parentNode.querySelectorAll(`#day-row-${dayId} ~ .extra-slot[data-day="${dayId}"]`).length + 1;

            let newRow = document.createElement('tr');
            newRow.classList.add('extra-slot');
            newRow.dataset.day = dayId;

            newRow.innerHTML = `
                <td style="display:none">
                    <input type="hidden" name="timetable[${dayId}][${index}][day_id]" value="${dayId}">
                </td>
                <td><input type="time" name="timetable[${dayId}][${index}][start_time]" class="form-control"></td>
                <td><input type="time" name="timetable[${dayId}][${index}][end_time]" class="form-control"></td>
                <td><input type="text" name="timetable[${dayId}][${index}][room_no]" class="form-control" placeholder="Room No"></td>
                <td><button type="button" class="btn btn-sm btn-danger remove-slot">Remove</button></td>
            `;

            // Insert after the last row for this day
            tableRow.parentNode.insertBefore(newRow, tableRow.nextSibling);
        }

        if (e.target.classList.contains('remove-slot')) {
            e.target.closest('tr').remove();
        }
    });
</script>
@endsection
