@extends('admin.layout')
@section('content')


    <div class="container-fluid">

        @if(!empty($alerts))
    <div id="alertSection" class="alert alert-info">
        <strong>📢 Student Monthly Alerts:</strong>
        <ul class="mt-2 mb-0">
            @foreach($alerts as $alert)
                <li>{{ $alert }}</li>
            @endforeach
        </ul>
    </div>

    <!-- ✅ Print Button -->
   <button onclick="printAlerts()" class="btn btn-primary mt-1 ms-5 ps-4 pe-4">
    🖨️ Print Alerts
</button>

@endif
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold mt-4">🏫 Institute Admin Dashboard</h1>
        </div>

        <!-- Stats Row -->
       <div class="row">
    <!-- Total Students -->
    <div class="col-xl-4 col-md-4 mb-4"> 
        <div class="card shadow dashboard-card border-left-primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Students</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_students ?? '1200' }}</div>
                    </div>
                    <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Teachers -->
    <div class="col-xl-4 col-md-4 mb-4">
        <div class="card shadow dashboard-card border-left-success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Teachers</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_teachers ?? '45' }}</div>
                    </div>
                    <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Classes -->
    <div class="col-xl-4 col-md-4 mb-4">
        <div class="card shadow dashboard-card border-left-info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Classes</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_classes }}</div>
                    </div>
                    <i class="fas fa-school fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Subjects (Commented out, agar add karna ho to uncomment) --}}
    {{-- <div class="col-xl-4 col-md-4 mb-4">
        <div class="card shadow dashboard-card border-left-warning h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Subjects</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_subjects ?? '12' }}</div>
                    </div>
                    <i class="fas fa-book fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div> --}}
</div>
        <!-- Charts Row -->
        <div class="row">
            <!-- Attendance Overview -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4 dashboard-card">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">📅 Attendance Overview</h6>
                        <i class="fas fa-chart-line text-primary"></i>
                    </div>
                    <div class="card-body">
                        <div class="chart-area">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fee Collection -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4 dashboard-card">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">💰 Fee Collection</h6>
                        <i class="fas fa-wallet text-primary"></i>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4 pb-2">
                            <canvas id="feeChart"></canvas>
                        </div>
                        <div class="mt-4 text-center small">
                            <span class="mr-2"><i class="fas fa-circle text-primary"></i> Paid</span>
                            <span class="mr-2"><i class="fas fa-circle text-danger"></i> Pending</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Section -->
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card shadow mb-4 dashboard-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">📢 Upcoming Events</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                📅 Parent-Teacher Meeting
                                <span class="badge badge-primary badge-pill">25 Sept</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                🧪 Science Exhibition
                                <span class="badge badge-success badge-pill">30 Sept</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                🏆 Sports Day
                                <span class="badge badge-warning badge-pill">15 Oct</span>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <style>
        .dashboard-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-radius: 12px;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .progress-bar {
            transition: width 0.4s ease-in-out;
        }
    </style>

   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

   <script>
function printAlerts() {
    const printContents = document.getElementById('alertSection').innerHTML;
    const newWindow = window.open('', '', 'width=800,height=600');
    newWindow.document.write('<html><head><title>Student Alerts</title>');
    newWindow.document.write('<style>body{font-family:Arial,sans-serif;padding:20px;} ul{list-style-type:square;}</style>');
    newWindow.document.write('</head><body>');
    newWindow.document.write(printContents);
    newWindow.document.write('</body></html>');
    newWindow.document.close();
    newWindow.print();
}
</script>

<script>
    const attendanceLabels = @json($days);
    const attendanceData = @json($attendancePercentages);
    const feeData = @json($feeData);

    document.addEventListener("DOMContentLoaded", function() {
        // Attendance Chart
        const ctxAttendance = document.getElementById('attendanceChart').getContext('2d');
        new Chart(ctxAttendance, {
            type: 'line',
            data: {
                labels: attendanceLabels,
                datasets: [{
                    label: 'Attendance %',
                    data: attendanceData,
                    fill: true,
                    borderColor: '#4e73df',
                    tension: 0.3
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true, max: 100 }
                }
            }
        });

        // Fee Chart
        const ctx = document.getElementById('feeChart').getContext('2d');
const feeData = @json($feeData);

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Paid', 'Pending'],
        datasets: [{
            data: [feeData.paid, feeData.pending],
            backgroundColor: ['#36A2EB', '#FF6384'],
        }]
    },
    options: {
        plugins: {
            tooltip: {
                callbacks: {
                    label: function (context) {
                        return context.label + ': ' + context.parsed + '%';
                    }
                }
            },
            legend: {
                position: 'bottom',
            },
        }
    }
});
   
    });
</script>

@endsection
