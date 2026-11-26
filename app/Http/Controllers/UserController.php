<?php

namespace App\Http\Controllers;

// use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Announcement;
use App\Models\AssignTeacherToClass;
use App\Models\Timetable;
use App\Models\Attendance;

class UserController extends Controller
{
   public function index()
   {
      return view('student.login');
   }

   public function authenticate(Request $request)
   {
      if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
         if (Auth::user()->role != 'student') {
            Auth::logout();
            return redirect()->route('student.login')->with('error', 'Unautherise user. Access denied! ');
         }
         return redirect()->route('student.dashboard');
      } else {
         return redirect()->route('student.login')->with('error', 'something went wrong');
      }
   }


    public function dashboard()
    {
        $user = Auth::user();

        // Announcements (existing logic)
        $data['announcement'] = Announcement::where(function ($q) use ($user) {
            $q->where('type', 'student')
              ->where(function ($sub) use ($user) {
                  $sub->whereNull('class_id')
                      ->orWhere('class_id', $user->class_id);
              });
        })->latest()->get();

        // Attendance summary (existing logic)
        $today = now()->toDateString();
        $todayRecord = Attendance::where('student_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        $attendanceSummary = (object)[
            'total_present' => ($todayRecord && $todayRecord->status == 'present') ? 1 : 0,
            'total_absent'  => ($todayRecord && $todayRecord->status == 'absent') ? 1 : 0,
            'total_leave'   => ($todayRecord && $todayRecord->status == 'leave') ? 1 : 0,
            'status'        => $todayRecord->status ?? null,
        ];

        $currentMonth = now()->month;
        $currentYear  = now()->year;

        $totalClasses = Attendance::where('student_id', $user->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->count();

        $presentCount = Attendance::where('student_id', $user->id)
            ->where('status', 'present')
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->count();

        $attendancePercentage = $totalClasses > 0
            ? round(($presentCount / $totalClasses) * 100)
            : 0;

        // Fee calculation
        $totalFee = $user->decided_fee ?? 0;
        $paidFee = \App\Models\StudentFee::where('student_id', $user->id)->sum('paid_amount');
        $pendingFee = max($totalFee - $paidFee, 0);

        // TIMETABLE: fetch slots for student's class AND student's batch (if stored)
        // If you store batch as batch string in users table (user->batch) use that.
        // If you used batch_id relation, adjust accordingly (->batch->name or join).
        $studentBatch = null;
        if (isset($user->batch_id) && $user->batch_id) {
            // if using batches table and relation, get name
            $studentBatch = optional($user->batch)->name;
        } elseif (isset($user->batch)) {
            // if you stored batch as string on users table
            $studentBatch = $user->batch;
        }

        $timetables = Timetable::with('day', 'class')
            ->where('class_id', $user->class_id)
            ->when($studentBatch, function ($q, $studentBatch) {
                $q->where('batch', $studentBatch);
            })
            ->orderBy('day_id')
            ->orderBy('start_time')
            ->get();

        $group = [];
        foreach ($timetables as $slot) {
            $group[$slot->day->name][] = [
                'class_name' => $slot->class->name ?? 'N/A',
                'batch'      => $slot->batch ?? ($studentBatch ?? '—'),
                'start_time' => date('h:i A', strtotime($slot->start_time)),
                'end_time'   => date('h:i A', strtotime($slot->end_time)),
                'room_no'    => $slot->room_no,
            ];
        }

        // pass everything to view
        $data['attendanceSummary']    = $attendanceSummary;
        $data['attendancePercentage'] = $attendancePercentage;
        $data['pendingFee']           = $pendingFee;
        $data['timetable']            = $group;
        $data['student']              = $user;

        return view('student.dashboard', $data);
    }


   public function mySubject()
   {
      $user = Auth::guard('web')->user();

      if (!$user) {
         return redirect()->route('student.login')->with('error', 'Please login first.');
      }

      if (!$user->studentClass) {
         return redirect()->back()->with('error', 'No class assigned to this student.');
      }

      $class_id = $user->studentClass->id;
      // ❌ Subject relation remove kar diya — sirf teacher aur class rakhi hai
      $data['my_subjects'] = AssignTeacherToClass::where('class_id', $class_id)
         // ->with('subject', 'teacher')
         ->with('teacher')
         ->get();

      return view('student.my_subject', $data);
   }



   public function logout()
   {
      Auth::logout();
      return redirect()->route('student.login')->with('error', 'Logout successfully');
   }

   public function changePassword()
   {
      return view('student.change_password');
   }

   public function updatePassword(Request $request)
   {
      $request->validate([
         'old_password' => 'required',
         'new_password' => 'required',
         'password_confirmation' => 'required|same:new_password',
      ]);
      $old_password = $request->old_password;
      $new_password = $request->new_password;
      $user = User::find(Auth::user()->id);
      if (Hash::check($old_password, $user->password)) {
         $user->passsword = $new_password;
         $user->update();
         return redirect()->back()->eith('success', 'Password Change Successfully');
      } else {
         return redirect()->back()->eith('error', 'OLd Password Does not match');
      }
   }

public function timetable()
{
    $student = Auth::user(); // ✅ logged-in student
    $class_id = $student->class_id;

    // ✅ Fetch timetable for this class
    $timetables = \App\Models\Timetable::with('day', 'class')
        ->where('class_id', $class_id)
        ->orderBy('day_id')
        ->orderBy('start_time')
        ->get();

    $group = [];

    foreach ($timetables as $slot) {
        $group[$slot->day->name][] = [
            'class_name' => $slot->class->name ?? 'N/A',
            'batch'      => $slot->batch ?? ($student->batch->name ?? 'N/A'), // ✅ FIXED
            'start_time' => date('h:i A', strtotime($slot->start_time)),
            'end_time'   => date('h:i A', strtotime($slot->end_time)),
            'room_no'    => $slot->room_no,
        ];
    }

    // ✅ Pass student + timetable to view
    return view('student.timetable', [
        'timetable' => $group,
        'student'   => $student
    ]);
}


}
