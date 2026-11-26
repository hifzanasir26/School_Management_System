@extends('admin.layout')

@section('customCss')
<style>
    body {
        background: #f1f3f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .form-container {
        max-width: 800px;
        margin: 40px auto;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.05);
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
    .btn-light {
        border-radius: 4px;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <div class="form-header">
        <span>Add Academic Year</span>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm float-end">🏠 Home</a>
    </div>

    <div class="form-body">
        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif

        <form action="{{ route('academic-year.store') }}" method="POST">
            @csrf

            <!-- Academic Year Input -->
            <div class="mb-3">
                <label for="name" class="form-label">Academic Year</label>
                <input type="text" class="form-control" id="name" name="name"
                    placeholder="e.g. 2024-2025" required>
                @error('name')
                    <p class="text-danger">{{ $message }}</p> 
                @enderror
            </div>

            <!-- Month Selection -->
            {{-- <div class="mb-3">
                <label for="months" class="form-label">Select Months</label>
                <select id="months" name="months[]" class="form-control" multiple required>
                    @foreach ([
                        'January', 'February', 'March', 'April', 'May', 'June',
                        'July', 'August', 'September', 'October', 'November', 'December'
                    ] as $month)
                        <option value="{{ $month }}">{{ $month }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Hold CTRL (Windows) or CMD (Mac) to select multiple months.</small>
                @error('months')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div> --}}

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection
