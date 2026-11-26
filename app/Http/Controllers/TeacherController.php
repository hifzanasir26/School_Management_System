<?php

namespace App\Http\Controllers;

use App\Models\AssignTeacherToClass;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Attendance;
use App\Models\Teacher;
use Illuminate\Support\Facades\Mail;
use App\Mail\TeacherWelcomeMail; //
use Carbon\Carbon;

class TeacherController extends Controller
{
    public function index()
    {
        return view('admin.teacher.form');
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => "required",
        'father_name' => "required",
        'cnic' => "required|string|max:15",
        'dob' => "required",
        'mobno' => "required",
        'email' => "required|email|unique:users,email",
        'password' => "required|min:6",
    ]);

    // Auto Generate Teacher ID
    $lastTeacher = User::where('role', 'teacher')->latest('id')->first();
    // $teacher_id = $lastTeacher ? 'TCH-' . str_pad($lastTeacher->id + 1, 3, '0', STR_PAD_LEFT) : 'TCH-001';

    $user = new User();
    $user->name = $request->name;
    $user->father_name = $request->father_name;
    $user->cnic = $request->cnic;
    $user->dob = $request->dob;
    $user->mobno = $request->mobno;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);
    $user->role = 'teacher';
    // $user->admission_no = $teacher_id; // ← AUTO ID
    $user->save();

    // Create Teacher Record (already in boot)
    // Boot mein hai: Teacher::create(['user_id' => $user->id]);

    // Send Email
    Mail::to($user->email)->send(new TeacherWelcomeMail($user, $request->password));

    return redirect()->route('teacher.create')->with('success', 'Teacher Added! Login details sent to email.');
}

    public function read()
    {
        $data['teachers'] = User::where('role', 'teacher')->latest()->get();
        return view('admin.teacher.table', $data);
    }

    public function delete($id)
    {
        $teacher = User::find($id);
        $teacher->delete();
        return redirect()->route('teacher.read')->with('success', 'Teacher Deleted Successfully');
    }

    public function edit($id)
    {
        $data['teacher'] = User::find($id);
        return view('admin.teacher.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $teacher = User::find($id);
        $teacher->name = $request->name;
        $teacher->father_name = $request->father_name;
        // $teacher->mother_name = $request->mother_name;
        $teacher->cnic = $request->cnic; // 👈 New field
        $teacher->dob = $request->dob;
        $teacher->mobno = $request->mobno;
        $teacher->email = $request->email;
        $teacher->update();

        return redirect()->route('teacher.read')->with('success', 'Teacher Data updated Successfully');
    }

    public function login()
    {
        return view('teacher.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if (Auth::guard('teacher')->attempt(['email' => $request->email, 'password' => $request->password])) {
            if (Auth::guard('teacher')->user()->role != 'teacher') {
                Auth::guard('teacher')->logout();
                return redirect()->route('teacher.login')->with('error', 'Unauthorised user. Access denied!');
            }
            return redirect()->route('teacher.dashboard');
        } else {
            return redirect()->route('teacher.login')->with('error', 'Something went wrong');
        }
    }

    public function dashboard()
    {
        $loggedInUser = auth('teacher')->user();
        $teacher = Teacher::where('user_id', $loggedInUser->id)->first();

        if (!$teacher) {
            return redirect()->route('teacher.login')->with('error', 'Teacher profile not found.');
        }

        $teacherProfileId = $teacher->id;
        $teacherUserId = $loggedInUser->id;
        $today = Carbon::today();

        // ✅ Today’s Classes
        $todaySlotsCount = \App\Models\Timetable::whereIn('class_id', function ($query) use ($teacherUserId) {
                $query->select('class_id')
                    ->from('assign_teacher_to_classes')
                    ->where('teacher_id', $teacherUserId);
            })
            ->count();

        // ✅ Students Count
        $studentsCount = User::where('role', 'student')
            ->whereIn('class_id', function ($query) use ($teacherUserId) {
                $query->select('class_id')
                    ->from('assign_teacher_to_classes')
                    ->where('teacher_id', $teacherUserId);
            })
            ->count();

        // ✅ Subjects Count (COMMENTED — not needed now)
        // $subjectsCount = AssignTeacherToClass::where('teacher_id', $teacherUserId)
        //     ->distinct('subject_id')->count('subject_id');
        $subjectsCount = 0; // 👈 since subjects removed

        // ✅ Classes Count
        $classesCount = AssignTeacherToClass::where('teacher_id', $teacherUserId)
            ->distinct('class_id')->count('class_id');

        // ✅ Announcements
        $announcements = \App\Models\Announcement::where('type', 'teacher')->latest()->take(5)->get();

        // ✅ Teacher Attendance Today
        $attendance = \App\Models\TeacherAttendance::where('teacher_id', $teacherProfileId)
            ->whereDate('date', $today)
            ->first();

        // ✅ Students Attendance Summary
        $attendanceSummary = \App\Models\Attendance::whereIn('class_id', function ($query) use ($teacherUserId) {
                $query->select('class_id')
                    ->from('assign_teacher_to_classes')
                    ->where('teacher_id', $teacherUserId);
            })
            ->whereDate('date', $today)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END),0) as total_present,
                COALESCE(SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END),0) as total_absent,
                COALESCE(SUM(CASE WHEN status = 'leave' THEN 1 ELSE 0 END),0) as total_leave
            ")
            ->first();

        if (!$attendanceSummary) {
            $attendanceSummary = (object)[
                'total_present' => 0,
                'total_absent' => 0,
                'total_leave' => 0,
            ];
        }

        $totalToday = $attendanceSummary->total_present + $attendanceSummary->total_absent + $attendanceSummary->total_leave;
        $attendancePercentage = $totalToday > 0 ? round(($attendanceSummary->total_present / $totalToday) * 100) : 0;

        // ✅ Teacher Monthly Attendance
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $monthlyData = \App\Models\TeacherAttendance::where('teacher_id', $teacherProfileId)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->selectRaw("
                COALESCE(SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END),0) as total_present,
                COUNT(*) as total_days
            ")
            ->first();

        $monthlyAttendancePercentage = $monthlyData->total_days > 0
            ? round(($monthlyData->total_present / $monthlyData->total_days) * 100)
            : 0;

        return view('teacher.dashboard', compact(
            'studentsCount',
            'subjectsCount',
            'classesCount',
            'announcements',
            'attendance',
            'today',
            'attendanceSummary',
            'attendancePercentage',
            'todaySlotsCount',
            'monthlyAttendancePercentage'
        ));
    }

    public function logout()
    {
        Auth::guard('teacher')->logout();
        return redirect()->route('teacher.login')->with('success', 'Log out successfully!');
    }

    public function myClass()
    {
        $teacher_id = Auth::guard('teacher')->user()->id;
        $data['assign_class'] = AssignTeacherToClass::where('teacher_id', $teacher_id)
            ->with(['class' /*, 'subject'*/]) // 👈 subject removed
            ->get();

        return view('teacher.my_class', $data);
    }

    public function checkEmail(Request $request)
    {
        $exists = User::where('email', $request->email)->exists();
        return response()->json(['exists' => $exists]);
    }
       public function trash($id){
        User::find($id)->delete();

        return redirect()->route('teacher.read')->with('success', 'Teacher deleted successfully');
    }
}
