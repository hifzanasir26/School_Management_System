<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <base href="{{ asset('admincss') }}/" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/dark.css" rel="stylesheet">
    @yield('customCss')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Admin</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Academic Year -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAnnouncement"
                    aria-expanded="false" aria-controls="collapseAnnouncement">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Announcement Manag</span>
                </a>
                <div id="collapseAnnouncement" class="collapse" aria-labelledby="headingAnnouncement"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('announcement.create') }}">➕ Add Announcement</a>
                        <a class="collapse-item" href="{{ route('announcement.read') }}">📋 View Announcement</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAttendance"
                    aria-expanded="false" aria-controls="collapseAttendance">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Attendance Management</span>
                </a>
                <div id="collapseAttendance" class="collapse" aria-labelledby="headingAttendance"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('admin.teacher.attendance') }}">➕ Add Attendance</a>
                        <a class="collapse-item" href="{{ route('admin.teacher.attendance.all_report') }}">📋Teacher
                            Attendance</a>
                        <a class="collapse-item" href="{{ route('attendance.report') }}">📋 Student Attendance</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAcademicYear"
                    aria-expanded="true" aria-controls="collapseAcademicYear">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Academic Year</span>
                </a>
                <div id="collapseAcademicYear" class="collapse" aria-labelledby="headingAcademicYear"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('academic-year.create') }}">➕ Add Academic Year</a>
                        <a class="collapse-item" href="{{ route('academic-year.read') }}">📋 View Academic Year</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseStudent"
                    aria-expanded="false" aria-controls="collapseStudent">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Student Management</span>
                </a>
                <div id="collapseStudent" class="collapse" aria-labelledby="headingStudent"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('student.create') }}">➕ Add Student</a>
                        <a class="collapse-item" href="{{ route('student.read') }}">📋 View Student</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTeacher"
                    aria-expanded="false" aria-controls="collapseTeacher">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Teacher Management</span>
                </a>
                <div id="collapseTeacher" class="collapse" aria-labelledby="headingTeacher"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('teacher.create') }}">➕ Add Teacher</a>
                        <a class="collapse-item" href="{{ route('teacher.read') }}">📋 View Teacher</a>
                    </div>
                </div>
            </li>

            <!-- Class Management -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseClass"
                    aria-expanded="true" aria-controls="collapseClass">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Courses Management</span>
                </a>
                <div id="collapseClass" class="collapse" aria-labelledby="headingClass"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('class.create') }}">➕ Add Class</a>
                        <a class="collapse-item" href="{{ route('class.read') }}">📋 View Class</a>
                    </div>
                </div>
            </li>

            <!-- Fee Head Management -->
            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFeeHead"
                    aria-expanded="true" aria-controls="collapseFeeHead">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Fee Head Management</span>
                </a>
                <div id="collapseFeeHead" class="collapse" aria-labelledby="headingFeeHead"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('fee-head.create') }}">➕ Add Fee Head</a>
                        <a class="collapse-item" href="{{ route('fee-head.read') }}">📋 View Fee Head</a>
                    </div>
                </div>
            </li> --}}

            <!-- Fee Structure Management -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseFeeStructure" aria-expanded="true" aria-controls="collapseFeeStructure">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Fee Structure Management</span>
                </a>
                <div id="collapseFeeStructure" class="collapse" aria-labelledby="headingFeeStructure"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('fee-structure.create') }}">➕ Add Fee Structure</a>
                        <a class="collapse-item" href="{{ route('fee-structure.read') }}">📋 View Fee Structure</a>
                    </div>
                </div>
            </li>

            <!-- Student Management -->
            <!-- Student Management -->


            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFee"
                    aria-expanded="false" aria-controls="collapseFee">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Student Fee Management</span>
                </a>
                <div id="collapseFee" class="collapse" aria-labelledby="headingFee" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('student-fees.create') }}">➕ Add Student Fee</a>
                        <a class="collapse-item" href="{{ route('student-fees.index') }}">📋 View Student Fee</a>
                    </div>
                </div>
            </li>


            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSubject"
                    aria-expanded="false" aria-controls="collapseSubject">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Subject Management</span>
                </a>
                <div id="collapseSubject" class="collapse" aria-labelledby="headingSubject"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('subject.create') }}">➕ Add Subject</a>
                        <a class="collapse-item" href="{{ route('subject.read') }}">📋 View Subject</a>
                    </div>
                </div>
            </li> --}}

            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseAssignSubject" aria-expanded="false" aria-controls="collapseAssignSubject">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Assign Subject Manag</span>
                </a>
                <div id="collapseAssignSubject" class="collapse" aria-labelledby="headingAssignSubject"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('assign-subject.create') }}">➕ Add Assign Subject</a>
                        <a class="collapse-item" href="{{ route('assign-subject.read') }}">📋 View Assign Subject</a>
                    </div>
                </div>
            </li> --}}



            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseAssignTeacher" aria-expanded="false" aria-controls="collapseAssignTeacher">
                    <i class="fas fa-fw fa-chalkboard-teacher"></i>
                    <span>Assign Teacher To Class</span>
                </a>
                <div id="collapseAssignTeacher" class="collapse" aria-labelledby="headingAssignTeacher"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded custom-collapse-inner">
                        <a class="collapse-item" href="{{ route('assign-teacher.create') }}">➕ Add Assign Teacher</a>
                        <a class="collapse-item" href="{{ route('assign-teacher.read') }}">📋 View Assign Teacher</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTimetable"
                    aria-expanded="false" aria-controls="collapseTimetable">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Timetable Management</span>
                </a>
                <div id="collapseTimetable" class="collapse" aria-labelledby="headingTimetable"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('timetable.create') }}">➕ Add Timetable</a>
                        <a class="collapse-item" href="{{ route('timetable.read') }}">📋 View Timetable</a>
                    </div>
                </div>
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
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">


                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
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

                        <!-- Dark Mode Toggle -->
                        <li class="nav-item mx-1">
                            <button id="themeToggle" class="btn btn-outline-secondary btn-sm rounded-circle"
                                title="Toggle Dark Mode">
                                🌙
                            </button>
                        </li>


                        <!-- 🌐 Language Switch Buttons -->
                        {{-- <li class="nav-item d-flex align-items-center mr-3">
                            <a href="{{ route('switchLang', 'en') }}" class="btn btn-primary">English</a>
                            <a href="{{ route('switchLang', 'ur') }}" class="btn btn-danger">اردو</a>
                        </li> --}}

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>


                            <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle"
                                    src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">

                                {{-- <div class="dropdown-divider"></div> --}}
                                <a class="dropdown-item" href="{{ route('admin.logout') }}">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>

                            </div>
                        </li>

                    </ul>

                </nav>

                {{-- <h4 class="ml-3 text-primary">{{ __('dashboard.welcome') }}</h4> --}}

                <!-- End of Topbar -->
                @yield('content')


            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>© {{ date('Y') }} Admin Dashboard | All Rights Reserved</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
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
