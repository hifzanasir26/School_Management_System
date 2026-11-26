<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ClassesController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AssignSubjectToClassController;
use App\Http\Controllers\AssignTeacherToClassController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\FeeHeadController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentAttendanceController;
use App\Http\Controllers\TeacherAttendanceController;
use App\Http\Controllers\StudentFeeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\StudentCoursePaymentController;
use App\Http\Controllers\VoucherController;
use App\Models\Announcement;
use Illuminate\Support\Facades\Mail;
use App\Models\FeeStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

Route::get('/', function () {
    return view('welcome');
});




Route::group(['prefix' => 'student'], function () {

    // GUEST ROUTES (Forgot Password + Login)
    Route::group(['middleware' => 'guest'], function () {
        Route::get('login', [UserController::class, 'index'])->name('student.login');
        Route::post('authenticate', [UserController::class, 'authenticate'])->name('student.authenticate');

        // STUDENT FORGOT PASSWORD
        Route::get('/forgot-password', function () {
            return view('student.forgot-password');
        })->name('student.password.request');

        Route::post('/forgot-password', function (Request $request) {
            $request->validate(['email' => 'required|email']);

            $user = \App\Models\User::where('email', $request->email)
                ->where('role', 'student')
                ->first();

            if (!$user) {
                return back()->withErrors(['email' => 'No student found with this email.']);
            }

            $token = app('auth.password.broker')->createToken($user);
            $user->sendPasswordResetNotification($token);

            return back()->with('status', 'Reset link sent! Check your email.');
        })->name('student.password.email');

        Route::get('/reset-password/{token}', function ($token, Request $request) {
            return view('student.reset-password', [
                'token' => $token,
                'email' => $request->query('email', '')
            ]);
        })->name('student.password.reset');

        Route::post('/reset-password', function (Request $request) {
            $request->validate([
                'token' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:6|confirmed',
            ]);

            $status = Password::broker('users')->reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $user->password = Hash::make($password);
                    $user->setRememberToken(Str::random(60));
                    $user->save();
                }
            );

            return $status === Password::PASSWORD_RESET
                ? redirect()->route('student.login')->with('status', 'Password reset successfully!')
                : back()->withErrors(['email' => 'Invalid or expired token.']);
        })->name('student.password.update');
    });

    // AUTHENTICATED ROUTES
    Route::group(['middleware' => 'auth'], function () {
        Route::get('dashboard', [UserController::class, 'dashboard'])->name('student.dashboard');
        Route::get('timetable', [UserController::class, 'timetable'])->name('student.timetable');
        Route::get('logout', [UserController::class, 'logout'])->name('student.logout');
        Route::get('change-password', [UserController::class, 'changePassword'])->name('student.changePassword');
        Route::get('update-password', [UserController::class, 'updatePassword'])->name('student.updatePassword');
        Route::get('my-subject', [UserController::class, 'mySubject'])->name('student.mySubject');
    });
});

Route::group(['prefix' => 'teacher'], function () {

    Route::group(['middleware' => 'teacher.guest'], function () {
        Route::get('login', [TeacherController::class, 'login'])->name('teacher.login');
        Route::post('authenticate', [TeacherController::class, 'authenticate'])->name('teacher.authenticate');
        Route::get('/forgot-password', function () {
            return view('teacher.forgot-password');
        })->name('teacher.password.request');

        // Send Reset Link
        Route::post('/forgot-password', function (Request $request) {
            $request->validate(['email' => 'required|email']);

            $user = \App\Models\User::where('email', $request->email)
                ->where('role', 'teacher')
                ->first();

            if (!$user) {
                return back()->withErrors(['email' => 'No teacher found with this email.']);
            }

            $token = app('auth.password.broker')->createToken($user);
            $user->sendPasswordResetNotification($token);

            return back()->with('status', 'Reset link sent! Check your email.');
        })->name('teacher.password.email');

        // Show Reset Password Form
        Route::get('/reset-password/{token}', function ($token, Request $request) {
            return view('teacher.reset-password', [
                'token' => $token,
                'email' => $request->query('email', '') // ← query se email lein
            ]);
        })->name('teacher.password.reset');

        // Handle Reset Password
        Route::post('/reset-password', function (Request $request) {
            $request->validate([
                'token' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:6|confirmed',
            ]);

            $status = Password::broker('users')->reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password)
                    ])->setRememberToken(Str::random(60));

                    $user->save();
                }
            );

            return $status === Password::PASSWORD_RESET
                ? redirect()->route('teacher.login')->with('status', __($status))
                : back()->withErrors(['email' => [__($status)]]);
        })->name('teacher.password.update');
    });

    Route::group(['middleware' => 'teacher.auth'], function () {
        Route::get('dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
        Route::get('my-class', [TeacherController::class, 'myClass'])->name('teacher.my-class');
        Route::get('logout', [TeacherController::class, 'logout'])->name('teacher.logout');
        Route::get('/teacher/my-attendance', [TeacherController::class, 'today'])
            ->name('teacher.attendance.today')
            ->middleware('auth');


        Route::get('/attendance', [StudentAttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance/store', [StudentAttendanceController::class, 'store'])->name('attendance.store');
        Route::get('/attendance/report', [StudentAttendanceController::class, 'report'])->name('attendance.report');
        Route::get('/teacher/student-attendance/monthly-report', [StudentAttendanceController::class, 'monthlyReport'])
            ->name('student.attendance.monthly_report');
    });
});
Route::group(['prefix' => 'admin'], function () {

    Route::group(['middleware' => 'admin.guest'], function () {
        Route::get('login', [AdminController::class, 'index'])->name('admin.login');
        Route::post('login', [AdminController::class, 'authenticate'])->name('admin.authenticate');

        Route::get('register', [AdminController::class, 'registerView'])->name('admin.register');
        Route::post('register', [AdminController::class, 'registerProcess'])->name('admin.register.process');

        // Forgot Password
        Route::get('change-password', [AdminController::class, 'changePasswordPage'])
            ->name('admin.change.password');

        Route::post('change-password', [AdminController::class, 'changePasswordUpdate'])
            ->name('admin.change.password.update');

        Route::get('/forgot-password', function () {
            return view('admin.forgot-password');
        })->name('admin.password.request');

        Route::post('/forgot-password', function (Request $request) {
            $request->validate(['email' => 'required|email']);

            $user = \App\Models\User::where('email', $request->email)
                ->where('role', 'admin')
                ->first();

            if (!$user) {
                return back()->withErrors(['email' => 'No admin found with this email.']);
            }

            $token = app('auth.password.broker')->createToken($user);
            $user->sendPasswordResetNotification($token);

            return back()->with('status', 'Reset link sent! Check your email.');
        })->name('admin.password.email');

        // Reset Form
        Route::get('/reset-password/{token}', function ($token, Request $request) {
            return view('admin.reset-password', [
                'token' => $token,
                'email' => $request->query('email', '')
            ]);
        })->name('admin.password.reset');

        // Handle Reset
        Route::post('/reset-password', function (Request $request) {
            $request->validate([
                'token' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:6|confirmed',
            ]);

            $status = Password::broker('users')->reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password)
                    ])->setRememberToken(Str::random(60));

                    $user->save();
                }
            );

            return $status === Password::PASSWORD_RESET
                ? redirect()->route('admin.login')->with('status', __($status))
                : back()->withErrors(['email' => [__($status)]]);
        })->name('admin.password.update');
    });


    Route::group(['middleware' => 'admin.auth'], function () {
        Route::get('logout', [AdminController::class, 'logout'])->name('admin.logout');
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('form', [AdminController::class, 'form'])->name('admin.form');
        Route::get('table', [AdminController::class, 'table'])->name('admin.table');

        Route::get('student-fees', [StudentFeeController::class, 'index'])->name('student-fees.index');
        Route::get('student-fees/create', [StudentFeeController::class, 'create'])->name('student-fees.create');
        Route::post('student-fees/store', [StudentFeeController::class, 'store'])->name('student-fees.store');
        Route::get('student-fees/report/{student}', [StudentFeeController::class, 'report'])->name('student-fees.report');
        Route::post('/student-fees/remaining', [StudentFeeController::class, 'getRemaining'])->name('student-fees.remaining');
        Route::get('student-fees/{id}/edit', [StudentFeeController::class, 'edit'])->name('student-fees.edit');
Route::put('student-fees/{id}', [StudentFeeController::class, 'update'])->name('student-fees.update');
Route::delete('student-fees/{id}', [StudentFeeController::class, 'destroy'])->name('student-fees.destroy');
Route::post('/student-fees/trash/{id}', [StudentFeeController::class, 'trash'])->name('student-fees.trash');




        Route::get('/teacher-attendance', [TeacherAttendanceController::class, 'index'])->name('admin.teacher.attendance');
        Route::post('/teacher-attendance', [TeacherAttendanceController::class, 'store'])->name('admin.teacher.attendance.store');
        Route::get('/teacher-attendance/{teacherId}/report', [TeacherAttendanceController::class, 'monthlyReport'])->name('admin.teacher.attendance.report');
        Route::get('/teacher-attendance/report', [TeacherAttendanceController::class, 'allReport'])->name('admin.teacher.attendance.all_report');


        // Academic year managment
        Route::get('academic-year/create', [AcademicYearController::class, 'index'])->name('academic-year.create');
        Route::post('academic-year/store', [AcademicYearController::class, 'store'])->name('academic-year.store');
        Route::get('academic-year/read', [AcademicYearController::class, 'read'])->name('academic-year.read');
        Route::get('academic-year/delete/{id}', [AcademicYearController::class, 'delete'])->name('academic-year.delete');
        Route::get('academic-year/edit/{id}', [AcademicYearController::class, 'edit'])->name('academic-year.edit');
        Route::post('academic-year/update', [AcademicYearController::class, 'update'])->name('academic-year.update');

        // Timetable Managment
        Route::get('timetable/create', [TimetableController::class, 'index'])->name('timetable.create');
        Route::post('timetable/store', [TimetableController::class, 'store'])->name('timetable.store');
        Route::get('timetable/read', [TimetableController::class, 'read'])->name('timetable.read');
        Route::get('timetable/delete/{id}', [TimetableController::class, 'delete'])->name('timetable.delete');
        Route::get('timetable/edit/{id}', [TimetableController::class, 'edit'])->name('timetable.edit');
        Route::put('timetable/update/{id}', [TimetableController::class, 'update'])->name('timetable.update');
        Route::get('timetable/get-batches/{class_id}', [TimetableController::class, 'getBatches'])->name('timetable.getBatches');

        // Announcement
        Route::get('announcemnt/create', [AnnouncementController::class, 'index'])->name('announcement.create');
        Route::post('announcemnt/store', [AnnouncementController::class, 'store'])->name('announcement.store');
        Route::get('announcemnt/read', [AnnouncementController::class, 'read'])->name('announcement.read');
        Route::get('announcemnt/delete/{id}', [AnnouncementController::class, 'delete'])->name('announcement.delete');
        Route::get('announcemnt/edit/{id}', [AnnouncementController::class, 'edit'])->name('announcement.edit');
        Route::post('announcemnt/update/{id}', [AnnouncementController::class, 'update'])->name('announcement.update');


        // Classes management
        Route::get('class/create', [ClassesController::class, 'index'])->name('class.create');
        Route::post('class/store', [ClassesController::class, 'store'])->name('class.store');
        Route::get('class/read', [ClassesController::class, 'read'])->name('class.read');
        Route::get('class/delete/{id}', [ClassesController::class, 'delete'])->name('class.delete');
        Route::get('class/edit/{id}', [ClassesController::class, 'edit'])->name('class.edit');
        Route::post('class/update', [ClassesController::class, 'update'])->name('class.update');

        // Subject
        Route::get('subject/create', [SubjectController::class, 'index'])->name('subject.create');
        Route::post('subject/store', [SubjectController::class, 'store'])->name('subject.store');
        Route::get('subject/read', [SubjectController::class, 'read'])->name('subject.read');
        Route::get('subject/delete/{id}', [SubjectController::class, 'delete'])->name('subject.delete');
        Route::get('subject/edit/{id}', [SubjectController::class, 'edit'])->name('subject.edit');
        Route::post('subject/update/{id}', [SubjectController::class, 'update'])->name('subject.update');

        //  Assign subject
        Route::get('assign-subject/create', [AssignSubjectToClassController::class, 'index'])->name('assign-subject.create');
        Route::post('assign-subject/store', [AssignSubjectToClassController::class, 'store'])->name('assign-subject.store');
        Route::get('assign-subject/read', [AssignSubjectToClassController::class, 'read'])->name('assign-subject.read');
        Route::get('assign-subject/delete/{id}', [AssignSubjectToClassController::class, 'delete'])->name('assign-subject.delete');
        Route::get('assign-subject/edit/{id}', [AssignSubjectToClassController::class, 'edit'])->name('assign-subject.edit');
        Route::post('assign-subject/update/{id}', [AssignSubjectToClassController::class, 'update'])->name('assign-subject.update');

        // assign teacher
        Route::get('assign-teacher/create', [AssignTeacherToClassController::class, 'index'])->name('assign-teacher.create');
        Route::post('assign-teacher/store', [AssignTeacherToClassController::class, 'store'])->name('assign-teacher.store');
        Route::get('findSubject', [AssignTeacherToClassController::class, 'findSubject'])->name('findSubject');
        Route::get('assign-teacher/read', [AssignTeacherToClassController::class, 'read'])->name('assign-teacher.read');
        Route::get('assign-teacher/delete/{id}', [AssignTeacherToClassController::class, 'delete'])->name('assign-teacher.delete');
        Route::get('assign-teacher/edit/{id}', [AssignTeacherToClassController::class, 'edit'])->name('assign-teacher.edit');
        Route::post('assign-teacher/update/{id}', [AssignTeacherToClassController::class, 'update'])->name('assign-teacher.update');

        // teacher managemnet
        Route::get('teacher/create', [TeacherController::class, 'index'])->name('teacher.create');
        Route::post('teacher/store', [TeacherController::class, 'store'])->name('teacher.store');
        Route::get('teacher/read', [TeacherController::class, 'read'])->name('teacher.read');
        Route::get('teacher/delete/{id}', [TeacherController::class, 'delete'])->name('teacher.delete');
        Route::get('teacher/edit/{id}', [TeacherController::class, 'edit'])->name('teacher.edit');
        Route::post('teacher/update/{id}', [TeacherController::class, 'update'])->name('teacher.update');
        Route::post('/check-email', [TeacherController::class, 'checkEmail'])->name('check.email');

        // feehead
        Route::get('fee-head/create', [FeeHeadController::class, 'index'])->name('fee-head.create');
        Route::post('fee-head/store', [FeeHeadController::class, 'store'])->name('fee-head.store');
        Route::get('fee-head/read', [FeeHeadController::class, 'read'])->name('fee-head.read');
        Route::get('fee-head/delete/{id}', [FeeHeadController::class, 'delete'])->name('fee-head.delete');
        Route::get('fee-head/edit/{id}', [FeeHeadController::class, 'edit'])->name('fee-head.edit');
        Route::post('fee-head/update', [FeeHeadController::class, 'update'])->name('fee-head.update');

        // fee structure
        Route::get('fee-structure/create', [FeeStructureController::class, 'index'])->name('fee-structure.create');
        Route::post('fee-structure/store', [FeeStructureController::class, 'store'])->name('fee-structure.store');
        Route::get('fee-structure/read', [FeeStructureController::class, 'read'])->name('fee-structure.read');
        Route::get('fee-structure/delete/{id}', [FeeStructureController::class, 'delete'])->name('fee-structure.delete');
        Route::get('fee-structure/edit/{id}', [FeeStructureController::class, 'edit'])->name('fee-structure.edit');
        Route::put('fee-structure/update/{id}', [FeeStructureController::class, 'update'])->name('fee-structure.update');
        Route::get('/get-student-months/{id}', [FeeStructureController::class, 'getStudentMonths']);
        Route::get('/get-students/{classId}', [StudentFeeController::class, 'getStudentsByClass']);
        Route::post('fee-structure/trash/{id}', [FeeStructureController::class, 'trash'])->name('feestructure.trash');
        Route::post('fee-structure/trash/{id}', [FeeStructureController::class, 'trash'])->name('feestructure.trash');



        // Student 
        Route::get('student/create', [StudentController::class, 'index'])->name('student.create');
        Route::post('student/store', [StudentController::class, 'store'])->name('student.store');
        Route::get('student/read', [StudentController::class, 'read'])->name('student.read');
        Route::get('student/delete/{id}', [StudentController::class, 'delete'])->name('student.delete');
        Route::get('student/edit/{id}', [StudentController::class, 'edit'])->name('student.edit');
        Route::post('student/update/{id}', [StudentController::class, 'update'])->name('student.update');
        Route::post('/check-email', [StudentController::class, 'checkEmail'])->name('check.email');
        Route::post('student/trash/{id}', [StudentController::class, 'trash'])->name('student.trash');


        Route::get('payments', [StudentCoursePaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/create', [StudentCoursePaymentController::class, 'create'])->name('payments.create');
        Route::post('payments/store', [StudentCoursePaymentController::class, 'store'])->name('payments.store');
        Route::get('payments/{id}', [StudentCoursePaymentController::class, 'show'])->name('payments.show');
        Route::delete('payments/{id}', [StudentCoursePaymentController::class, 'destroy'])->name('payments.destroy');

        // vouchers
        Route::get('voucher/submitted/{id}', [VoucherController::class, 'submitted'])->name('voucher.submitted');
        Route::get('voucher/pending/{id}', [VoucherController::class, 'pending'])->name('voucher.pending');
        Route::post('voucher/batch', [VoucherController::class, 'batch'])->name('voucher.batch');
        Route::get('/vouchers/pending/all', [VoucherController::class, 'generateAllPending'])
            ->name('voucher.allPending');


        Route::get('/student-fees/voucher/{id}', [StudentFeeController::class, 'voucher'])->name('student-fees.voucher');
    });
});
Route::get('/check-announcement', function () {
    $latest = Announcement::latest()->first();
    return response()->json(['message' => $latest->message ?? null]);
});
// Route::get('/switch-language/{lang}', function ($lang) {
//     Session::put('locale', $lang);
//     App::setLocale($lang);
//     return redirect()->back();
// })->name('switchLang');


Route::get('/send-test-email', function () {
    Mail::raw('SMTP is working fine!', function ($message) {
        $message->to('hifzanasir26@gmail.com') // jis email par test bhejna hai
            ->subject('SMTP Testing Email');
    });

    return "Email sent successfully!";
});
