<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\AssignTeacherToClass;
use App\Models\Teacher;
use App\Models\Classes;
use Carbon\Carbon;


class StudentAttendanceController extends Controller
{
    // Attendance Form (Load Students)
    public function index(Request $request)
    {
        // @dd($request->all());

        $teacherId = Auth::guard('teacher')->id();

        // ✅ Teacher ki assigned classes fetch karo
        $assignedClasses = AssignTeacherToClass::where('teacher_id', $teacherId)
            ->with('class')
            ->get()
            ->pluck('class');

        $selectedClass = $request->class_id;
        $date = $request->date ?? date('Y-m-d');
        $students = collect();

        if ($selectedClass) {
            // ✅ Ensure class teacher ki assigned classes me exist karti hai
            if (!$assignedClasses->contains('id', $selectedClass)) {
                abort(403, 'You are not allowed to mark attendance for this class.');
            }

            $students = User::where('role', 'student')
                ->where('class_id', $selectedClass)
                ->get();
        }

        return view('teacher.attendancestudent', [
            'classes' => $assignedClasses,
            'students' => $students,
            'selectedClass' => $selectedClass,
            'date' => $date,
        ]);
    }

    // Attendance Save
    public function store(Request $request)
    {
        $request->validate([
            'class_id'   => 'required|exists:classes,id',
            'date'       => 'required|date',
            'attendance' => 'required|array',
        ]);

        // ✅ Logged-in teacher ka record fetch karo
        $teacher = \App\Models\Teacher::where('user_id', Auth::guard('teacher')->id())->first();
        //    dd(Auth::guard('teacher')->id());
        if (!$teacher) {
            return back()->with('error', 'Teacher record not found!');
        }

        foreach ($request->attendance as $studentId => $data) {
            \App\Models\Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'class_id'   => $request->class_id,
                    'date'       => $request->date,
                ],
                [
                    'teacher_id' => $teacher->id, // ✅ FIX ADDED
                    'status'     => $data['status'] ?? 'absent',
                    'reason'     => $data['reason'] ?? null,
                    'is_late'    => isset($data['is_late']) ? 1 : 0,
                    'marked_at'  => now()->format('H:i:s'),
                ]
            );
        }

        return redirect()->route('attendance.report', [
            'class_id' => $request->class_id,
            'date'     => $request->date,
        ])->with('success', 'Attendance saved successfully!');
    }



    // Attendance Report (Show Saved Data)
public function report(Request $request)
{
    $teacherId = Auth::guard('teacher')->id();

    // Classes with their students (teacher assigned classes only)
    $classes = AssignTeacherToClass::where('teacher_id', $teacherId)
        ->with('class.students') // load students relation
        ->get()
        ->pluck('class');

    $selectedClass = $request->class_id ?? null;
    $selectedStudent = $request->student_id ?? null;
    $date = $request->date ?? null;
    $month = $request->month ?? null;
    $year = $request->year ?? null;

    $attendance = collect();

    if ($selectedClass) {
        $query = Attendance::where('class_id', $selectedClass)
            ->with(['student', 'class']);

        // ✅ Student filter
        if ($selectedStudent) {
            $query->where('student_id', $selectedStudent);
        }

        // ✅ Date filter (priority)
        if ($date && $date != '') {
            try {
                $parsed = \Carbon\Carbon::parse($date)->toDateString();
                $query->whereDate('date', $parsed);
            } catch (\Exception $e) {
                $query->whereRaw('0 = 1'); // invalid date = no results
            }
        } else {
            // Convert month name to number if necessary
            if ($month && !is_numeric($month)) {
                try {
                    $month = \Carbon\Carbon::parse($month)->month;
                } catch (\Exception $e) {
                    $month = null;
                }
            }

            // ✅ Month / Year filter
            if ($month && $year) {
                $query->whereMonth('date', $month)->whereYear('date', $year);
            } elseif ($month && !$year) {
                $query->whereMonth('date', $month);
            } elseif (!$month && $year) {
                $query->whereYear('date', $year);
            } else {
                $query->whereMonth('date', \Carbon\Carbon::now()->month)
                      ->whereYear('date', \Carbon\Carbon::now()->year);
            }
        }

        $attendance = $query->orderBy('date', 'desc')->get();
    }

    return view('teacher.attendance.report', [
        'classes' => $classes,
        'attendance' => $attendance,
        'selectedClass' => $selectedClass,
        'selectedStudent' => $selectedStudent,
        'date' => $date,
        'month' => $month,
        'year' => $year,
    ]);
}




    public function monthlyReport(Request $request)
    {
        $teacherId = Auth::guard('teacher')->id();

        // Teacher ke assigned classes
        $assignedClasses = AssignTeacherToClass::where('teacher_id', $teacherId)
            ->with('class')
            ->get()
            ->pluck('class');

        $month = $request->month ?? date('m');
        $year  = $request->year ?? date('Y');
        $selectedClass = $request->class_id;

        $students = collect();
        $attendanceData = [];

        if ($selectedClass) {
            // Check teacher access
            if (!$assignedClasses->contains('id', $selectedClass)) {
                abort(403, 'You are not allowed to view attendance for this class.');
            }

            // Class ke students
            $students = User::where('role', 'student')
                ->where('class_id', $selectedClass)
                ->get();

            foreach ($students as $student) {
                $records = Attendance::where('student_id', $student->id)
                    ->where('class_id', $selectedClass)
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->get();

                $attendanceData[] = [
                    'student' => $student,
                    'present' => $records->where('status', 'present')->count(),
                    'absent'  => $records->where('status', 'absent')->count(),
                    'leave'   => $records->where('status', 'leave')->count(),
                    'records' => $records,
                ];
            }
        }

        return view('teacher.attendance.monthly_report', [
            'classes' => $assignedClasses,
            'attendanceData' => $attendanceData,
            'selectedClass' => $selectedClass,
            'month' => $month,
            'year' => $year,
        ]);
    }
}
