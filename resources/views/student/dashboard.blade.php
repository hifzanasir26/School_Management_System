@extends('student.layout')
@section('content')
    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Announcements -->
        {{-- <div class="row">
            <div class="col-md-12">
                @foreach ($announcement as $item)
                    <div class="alert shadow-sm" style="background-color:#f0f8ff; color:#004085; border:1px solid #b8daff;">
                        <i class="fas fa-bullhorn mr-2"></i>
                        {{ $item->message }}
                    </div>
                @endforeach
            </div>
        </div> --}}
        <div class="row">
            <div class="col-md-12">
                @if ($announcement->count() > 0)
                    @php
                        $latest = $announcement->first();
                    @endphp
                    <div class="alert shadow-sm" style="background-color:#f0f8ff; color:#004085; border:1px solid #b8daff;">
                        <i class="fas fa-bullhorn mr-2"></i>
                        {{ $latest->message }}
                    </div>
                @endif

            </div>
        </div>


        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold mt-4">🧑‍🎓 Student Dashboard

                @if (\Carbon\Carbon::parse(Auth::user()->dob)->isBirthday())
                    <span class="badge ml-2" style="background-color:#ff69b4; color:white;">
                        🎉 Happy Birthday {{ Auth::user()->name }} 🎂
                    </span>
                @endif
            </h1>
        </div>

        <!-- Content Row -->
        <div class="row justify-content-center">
    <!-- Welcome Card -->
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body text-center">
                <h5 class="font-weight-bold text-primary">Welcome, {{ Auth::user()->name }} 🎓</h5>
                <p class="mb-0 text-gray-600">
                    Class: {{ Auth::user()->studentClass->name ?? 'N/A' }} <br>
                    Academic Year: {{ Auth::user()->studentAcademicYear->name ?? 'N/A' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Attendance Card -->
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    My Attendance ({{ now()->format('F') }})
                </div>
                <div class="d-flex align-items-center">
                    <h4 class="font-weight-bold text-gray-800 mb-0 mr-3">
                        {{ $attendancePercentage }}%
                    </h4>
                    <div class="progress w-100">
                        <div class="progress-bar bg-success" role="progressbar"
                            style="width: {{ $attendancePercentage }}%" 
                            aria-valuenow="{{ $attendancePercentage }}"
                            aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fees Card -->
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                    Pending Fees
                </div>
                <h4 class="font-weight-bold text-gray-800 mb-0">
                    PKR {{ number_format($pendingFee) }}
                </h4>
            </div>
        </div>
    </div>
</div>

        @if ($attendanceSummary)
            <div class="card mt-3 shadow">
                <div class="card-body text-center">
                    <h4 class="mb-3"><i class="fas fa-clipboard-check text-primary"></i> Today's Attendance</h4>
                    <div
                        class="alert 
                @if ($attendanceSummary->status == 'present') alert-success 
                @elseif($attendanceSummary->status == 'absent') alert-danger 
                @elseif($attendanceSummary->status == 'leave') alert-warning 
                @else alert-secondary @endif">
                        <strong>Status:</strong>
                        {{ $attendanceSummary->status ? ucfirst($attendanceSummary->status) : 'No record today' }}
                    </div>
                </div>
            </div>
        @endif





    </div>

    {{-- <script>
        // 🔔 Save last seen message (to detect new one)
        let lastMessage = "{{ $latest->message ?? '' }}";

        // 🔁 Check every 10 seconds for new announcement
        setInterval(() => {
            fetch("{{ url('/check-announcement') }}")
                .then(res => res.json())
                .then(data => {
                    if (data.message && data.message !== lastMessage) {
                        lastMessage = data.message;

                        // 🔊 Play notification sound
                        const audio = new Audio('/sounds/notification.mp3');
                        audio.play();

                        // 📢 Show popup
                        alert('📢 New Announcement:\n' + data.message);

                        // 🧭 Update visible div on page
                        const alertBox = document.querySelector('.alert.shadow-sm');
                        if (alertBox) {
                            alertBox.innerHTML = '<i class="fas fa-bullhorn mr-2"></i> ' + data.message;
                        }
                    }
                })
                .catch(err => console.error('Announcement check failed:', err));
        }, 10000); // every 10 seconds
    </script> --}}



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sound = new Audio('{{ asset('sounds/notify.mp3') }}');
            let lastMessage = "{{ $latest->message ?? '' }}";

            // Allow autoplay after first click
            document.body.addEventListener('click', () => {
                sound.play().catch(() => console.log('Audio unlocked'));
                sound.pause();
                sound.currentTime = 0;
            }, {
                once: true
            });

            // Check every 10 seconds for new announcement
            setInterval(() => {
                fetch('{{ url('/check-announcement') }}') // ✅ fixed route
                    .then(response => response.json())
                    .then(data => {
                        if (data.message && data.message !== lastMessage) {
                            lastMessage = data.message;

                            // Play notification sound
                            sound.play().catch(err => console.log('Autoplay blocked:', err));

                            // Show popup
                            alert('📢 New Announcement:\n' + data.message);

                            // Update visible alert box
                            const alertBox = document.querySelector('.alert.shadow-sm');
                            if (alertBox) {
                                alertBox.innerHTML = '<i class="fas fa-bullhorn mr-2"></i> ' + data
                                    .message;
                            }
                        }
                    })
                    .catch(err => console.error('Announcement check failed:', err));
            }, 10000);
        });
    </script>
@endsection
