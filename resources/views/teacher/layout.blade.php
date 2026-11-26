<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Teacher - Dashboard</title>

    <!-- Custom fonts -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- SB Admin 2 styles -->
    <base href="{{ asset('admincss') }}/" />
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/dark.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f4f6f9;
        }

        /* Sidebar Customization */
        .sidebar {
            background: linear-gradient(180deg, #004085 0%, #0069d9 100%) !important;
            font-weight: 500;
        }

        .sidebar .nav-item .nav-link {
            font-size: 15px;
            padding: 12px 18px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-item .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
        }

        .sidebar-brand-text {
            font-size: 18px;
            font-weight: 700;
        }

        /* Topbar Customization */
        .topbar {
            border-bottom: 1px solid #e3e6f0;
            background: #fff;
        }

        .topbar .navbar-search .form-control {
            border-radius: 30px;
            padding-left: 15px;
        }

        /* Card Customization */
        .card {
            border-radius: 10px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.05);
        }

        /* User Dropdown */
        .dropdown-menu {
            border-radius: 8px;
        }

        /* Footer */
        footer.sticky-footer {
            background: #ffffff;
            font-size: 14px;
            padding: 12px 0;
            border-top: 1px solid #e3e6f0;
        }
    </style>
    @yield('customCss')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center"
                href="{{ route('teacher.dashboard') }}">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="sidebar-brand-text mx-2">Teacher</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-2">

            <!-- Navigation -->
            <li class="nav-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('teacher.dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('teacher.my-class') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('teacher.my-class') }}">
                    <i class="fas fa-book"></i>
                    <span>My Classes</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAttendance"
                    aria-expanded="false" aria-controls="collapseAttendance">
                    <i class="fas fa-check-circle"></i>
                    <span>Attendance</span>
                </a>
                <div id="collapseAttendance" class="collapse" aria-labelledby="headingAttendance"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('attendance.index') }}">Mark Attendance</a>
                        <a class="collapse-item" href="{{ route('attendance.report') }}">Attendance Report</a>
                    </div>
                </div>
            </li>


            <li class="nav-item">
                <a class="nav-link text-danger" href="{{ route('teacher.logout') }}">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow-sm">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Search Bar -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small"
                                placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>

                          <li class="nav-item mx-1">
                            <button id="themeToggle" class="btn btn-outline-secondary btn-sm rounded-circle"
                                title="Toggle Dark Mode">
                                🌙
                            </button>
                        </li>

                        <!-- User Info -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    {{ auth('teacher')->user()->name ?? 'Teacher' }}
                                </span>

                                <img class="img-profile rounded-circle"
                                    src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png">
                            </a>

                            <!-- Dropdown Menu -->
                            {{-- <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                {{-- <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a> --}}
                            {{-- <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="{{ route('teacher.logout') }}">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div> --}}
                        </li>
                    </ul>

                </nav>
                <!-- End of Topbar -->

                @yield('content')

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white shadow-sm">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>© {{ date('Y') }} Teacher Dashboard | All Rights Reserved</span>
                    </div>
                </div>
            </footer>
        </div>
        <!-- End of Content Wrapper -->
    </div>

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const body = document.body;
            const toggle = document.getElementById("themeToggle");
            const savedTheme = localStorage.getItem("theme");

            // Apply saved theme
            if (savedTheme === "dark") {
                body.classList.add("dark-mode");
                toggle.textContent = "☀️";
            }

            // Toggle button click
            toggle.addEventListener("click", function() {
                body.classList.toggle("dark-mode");
                const isDark = body.classList.contains("dark-mode");
                toggle.textContent = isDark ? "☀️" : "🌙";
                localStorage.setItem("theme", isDark ? "dark" : "light");
            });
        });
    </script>
    @yield('customJs')
</body>

</html>
