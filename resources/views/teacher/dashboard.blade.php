@extends('teacher.layout')

@section('content')
    <style>
        .dashboard-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .dashboard-icon {
            font-size: 2.3rem;
            opacity: 0.3;
        }

        .dashboard-title {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .dashboard-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
        }
    </style>

    <div class="container-fluid">
             @if (isset($announcements) && count($announcements) > 0)
            <div class="row mt-4">
                <div class="col-md-12">
                    <h5 class="font-weight-bold text-primary mb-3">
                        <i class="fas fa-bullhorn"></i> Announcements
                    </h5>
                    @foreach ($announcements as $announcement)
                        <div class="alert alert-info shadow-sm">
                            <i class="fas fa-bullhorn mr-2"></i> {{ $announcement->message }}
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold mt-4">🧑‍🏫 Teacher Dashboard</h1>
        </div>

        <div class="row justify-content-center">
    <!-- Total Students -->
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
        <div class="card dashboard-card bg-primary text-white shadow h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="dashboard-title">Total Students</div>
                    <div class="dashboard-value">{{ $studentsCount ?? 0 }}</div>
                </div>
                <i class="fas fa-user-graduate dashboard-icon"></i>
            </div>
        </div>
    </div>

    <!-- Classes -->
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
        <div class="card dashboard-card bg-info text-white shadow h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="dashboard-title">Classes</div>
                    <div class="dashboard-value">{{ $classesCount ?? 0 }}</div>
                </div>
                <i class="fas fa-chalkboard dashboard-icon"></i>
            </div>
        </div>
    </div>

    <!-- Today's Classes -->
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
        <div class="card dashboard-card bg-warning text-white shadow h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="dashboard-title">Today's Classes</div>
                    <div class="dashboard-value">{{ $todaySlotsCount ?? 0 }}</div>
                </div>
                <i class="fas fa-calendar-alt dashboard-icon"></i>
            </div>
        </div>
    </div>
</div>

        <!-- ✅ Teacher's Own Attendance -->
        <div class="card mt-3 shadow">
            <div class="card-body text-center">
                <h4 class="mb-3">
                    📅 My Attendance
                    ({{ $today ? \Carbon\Carbon::parse($today)->format('d M Y') : now()->format('d M Y') }})
                </h4>

                @if (isset($attendance) && $attendance)
                    <p>
                        Status:
                        @if ($attendance->status == 'present')
                            ✅ Present
                        @elseif($attendance->status == 'absent')
                            ❌ Absent
                        @elseif($attendance->status == 'leave')
                            🟡 On Leave
                        @endif
                    </p>
                @else
                    <p>No attendance marked yet for today.</p>
                @endif
            </div>
        </div>

        <!-- ✅ Attendance Summary -->
        <div class="card my-3 shadow">
            <div class="card-body">
                <h4 class="mb-3"><i class="fas fa-clipboard-check text-primary"></i> Today's Attendance Student</h4>
                <div class="row">
                    <div class="col-md-4">
                        <div class="alert alert-success text-center">
                            <strong>Present:</strong> {{ $attendanceSummary->total_present ?? 0 }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-danger text-center">
                            <strong>Absent:</strong> {{ $attendanceSummary->total_absent ?? 0 }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-warning text-center">
                            <strong>Leave:</strong> {{ $attendanceSummary->total_leave ?? 0 }}
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="font-weight-bold">Today's Attendance %</label>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ $attendancePercentage ?? 0 }}%">
                            {{ $attendancePercentage ?? 0 }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcements -->
   
    </div>
@endsection
