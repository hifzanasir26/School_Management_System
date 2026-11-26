<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Carbon\Carbon;

class TeacherAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date)->toDateString() : Carbon::now()->toDateString();

        // teachers with user relation (so we can safely use $teacher->name)
        $teachers = Teacher::with('user')->get()->sortBy('name');

        // existing attendances keyed by teacher_id
        $existing = TeacherAttendance::whereDate('date', $date)->get()->keyBy('teacher_id');

        return view('admin.teacher_attendance.index', compact('teachers', 'existing', 'date'));
    }

  public function store(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'status' => 'required|array',
    ]);

    $date = $request->date;

    foreach ($request->status as $teacherId => $status) {
        $status = in_array($status, ['present', 'absent', 'leave']) ? $status : 'present';

        $reason = $request->reason[$teacherId] ?? null;   // 👈 reason per teacher
        $late   = $request->late[$teacherId] ?? false;    // 👈 late per teacher

        TeacherAttendance::updateOrCreate(
            ['teacher_id' => $teacherId, 'date' => $date],
            [
                'status' => $status,
                'reason' => $reason,
                'late'   => (bool) $late,
            ]
        );
    }

    return redirect()->back()->with('success', "Attendance for {$date} saved.");
}


    public function monthlyReport(Request $request, $teacherId)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;

        $attendance = TeacherAttendance::where('teacher_id', $teacherId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();

        $present = $attendance->where('status','present')->count();
        $absent  = $attendance->where('status','absent')->count();
        $leave   = $attendance->where('status','leave')->count();

        $teacher = Teacher::with('user')->findOrFail($teacherId);

        return view('admin.teacher_attendance.report', compact('attendance','present','absent','leave','month','year','teacher'));
    }

    public function allReport(Request $request)
{
    $month = $request->month ?? now()->month;
    $year  = $request->year ?? now()->year;
    $teacherId = $request->teacher_id ?? null;

    // Sab teachers fetch karo
    $teachers = \App\Models\Teacher::with('user')->get();

    $attendanceData = [];

    foreach ($teachers as $teacher) {
        $query = \App\Models\TeacherAttendance::where('teacher_id', $teacher->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        if ($teacherId && $teacherId != $teacher->id) {
            continue; // agar specific teacher filter hua hai
        }

        $records = $query->get();

        $attendanceData[] = [
            'teacher'  => $teacher,
            'present'  => $records->where('status', 'present')->count(),
            'absent'   => $records->where('status', 'absent')->count(),
            'leave'    => $records->where('status', 'leave')->count(),
            'records'  => $records,
        ];
    }

    return view('admin.teacher_attendance.all_report', compact('attendanceData', 'teachers', 'month', 'year', 'teacherId'));
}

}
