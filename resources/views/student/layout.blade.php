<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Student Dashboard">
    <meta name="author" content="">

    <title>Student - Dashboard</title>

    <!-- Fonts -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-9/Jr6W+Kvq4qtw+yRUXEds7ZGXnBb2+g1WHDnM4HslKqT1jB+LCRu4lDqvX6yOxugIhiMFiDkPqJZkAEXz5V2w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Styles -->
    <base href="{{ asset('admincss') }}/" />
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/dark.css" rel="stylesheet">
    <style>
        .sidebar-brand-text {
            font-size: 1rem;
            font-weight: 700;
        }

        .sidebar .nav-item .nav-link i {
            font-size: 1rem;
            margin-right: 6px;
        }
    </style>
    @yield('customCss')
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center"
                href="{{ route('student.dashboard') }}">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Student</div>
            </a>

            <hr class="sidebar-divider my-0">

            <!-- Dashboard -->
            <li class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('student.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- My Subjects -->
            <li class="nav-item {{ request()->routeIs('student.mySubject') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('student.mySubject') }}">
                    <i class="fas fa-book-open"></i>
                    <span>My Subjects</span>
                </a>
            </li>

            <!-- Timetable -->
            <li class="nav-item {{ request()->routeIs('student.timetable') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('student.timetable') }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Timetable</span>
                </a>
            </li>

            <!-- Logout -->
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link text-danger" href="{{ route('student.logout') }}">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>

        </ul>
        <!-- End Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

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

                    <!-- Topbar Right -->
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>

                         <li class="nav-item mx-1">
                            <button id="themeToggle" class="btn btn-outline-secondary btn-sm rounded-circle"
                                title="Toggle Dark Mode">
                                🌙
                            </button>
                        </li>
                        @php
                            $student = auth()->user(); // logged in student ka data
                        @endphp
                        <!-- User Info -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    {{ auth()->user()->name ?? 'Student' }}
                                </span>

                                <img class="img-profile rounded-circle"
                                    src="https://cdn-icons-png.flaticon.com/512/2995/2995620.png">
                            </a>

                            {{-- <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('student.logout') }}">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                                </a>
                            </div> --}}
                        </li>
                    </ul>
                </nav>
                <!-- End Topbar -->

                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; {{ date('Y') }} Student Dashboard</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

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
