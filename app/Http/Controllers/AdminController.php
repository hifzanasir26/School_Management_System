<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\AcademicYear;
use App\Models\User;
use App\Models\Classes;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])) {
            if (Auth::guard('admin')->user()->role != 'admin') {
                Auth::guard('admin')->logout();
                return redirect()->route('admin.login')->with('error', 'Unautherise user. Access denied! ');
            }
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('admin.login')->with('error', 'something went wrong');
        }
    }
    public function  register()
    {
        $user = new User();
        $user->name = 'Admin';
        $user->role = 'admin';
        $user->email = 'admin@gmail.com';
        $user->password = Hash::make('admin');
        $user->class_id = Classes::first()->id ?? null;
        $user->academic_year_id = AcademicYear::first()->id ?? null;


        $user->save();
        return redirect()->route('admin.login')->with('success', 'User created sucessfully');
    }

    public function dashboard()
    {
        $days = [];
        $attendancePercentages = [];

        // 📅 Attendance Chart Data
        for ($i = 4; $i >= 0; $i--) {
            $date = \Carbon\Carbon::today()->subDays($i)->toDateString();
            $days[] = \Carbon\Carbon::parse($date)->format('D'); // Mon, Tue, ...

            $total = \App\Models\Attendance::whereDate('date', $date)
                ->whereHas('user', function ($q) {
                    $q->where('role', 'student');
                })
                ->count();

            $present = \App\Models\Attendance::whereDate('date', $date)
                ->whereHas('user', function ($q) {
                    $q->where('role', 'student');
                })
                ->where('status', 'present')
                ->count();

            $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
            $attendancePercentages[] = $percentage;
        }

        $data['days'] = $days;
        $data['attendancePercentages'] = $attendancePercentages;

        // 💰 Fee Collection Stats
$allFees = \App\Models\StudentFee::select('student_id', 'fee_structure_id', 'paid_amount', 'remaining_amount')->get();

        $paid = 0;
        $pending = 0;

        $grouped = $allFees->groupBy(function ($fee) {
            return $fee->student_id . '-' . $fee->fee_structure_id;
        });

        foreach ($grouped as $group) {
$totalPaid = $group->sum('paid_amount');
            $latestRemaining = $group->last()->remaining_amount ?? 0;

            $paid += $totalPaid;
            $pending += $latestRemaining;
        }

        $total = $paid + $pending;
        $paidPercent = $total > 0 ? round(($paid / $total) * 100, 2) : 0;
        $pendingPercent = $total > 0 ? round(($pending / $total) * 100, 2) : 0;

        $data['feeData'] = [
            'paid' => $paidPercent,
            'pending' => $pendingPercent,
        ];

        // 🎯 Monthly Student Alert Logic (Day Match Only)
        $today = \Carbon\Carbon::today();
        $alerts = [];

        // ✅ Fetch students with class relation
        $students = \App\Models\User::with('studentClass')
            ->where('role', 'student')
            ->get();

        foreach ($students as $student) {
            if (!empty($student->admission_date)) {
                $admission = \Carbon\Carbon::parse($student->admission_date)->startOfDay();
                $monthsPassed = $admission->diffInMonths($today);

                // ✅ sirf day check karna (month/year ignore)
                if ($monthsPassed > 0 && $admission->day == $today->day) {
                    $className = optional(optional($student->studentClass)->feeHead)->name
                        ?? optional($student->studentClass)->name
                        ?? 'Unknown Class';

                    $fatherName = $student->father_name ?? 'N/A';
                    $alerts[] = "{$student->name} ({$fatherName}) from {$className} has completed {$monthsPassed} month(s) since admission.";
                }
            }
        }

        $data['alerts'] = $alerts;

        // 📊 Dashboard Counts
        $data['total_students'] = \App\Models\User::where('role', 'student')->count();
        $data['total_teachers'] = \App\Models\User::where('role', 'teacher')->count();
        $data['total_classes'] = \App\Models\Classes::count();
        $data['total_subjects'] = \App\Models\Subject::count();

        return view('admin.dashboard', $data);
    }


    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login')->with('success', 'log out sucessfully!');
    }

    public function registerView()
    {
        return view('admin.register');
    }

    public function registerProcess(Request $request)
    {
        // check if admin already exists
        $existingAdmin = User::where('role', 'admin')->first();
        if ($existingAdmin) {
            return redirect()->route('admin.login')->with('error', 'Admin account already exists! Please log in.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = new \App\Models\User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = 'admin';
        $user->password = \Hash::make($request->password);
        $user->save();

        return redirect()->route('admin.login')->with('success', 'Admin account created successfully! Please log in.');
    }

    public function changePasswordPage()
{
    return view('admin.change-password');
}

public function changePasswordUpdate(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'password' => 'required|min:6|confirmed',
    ]);

    if (!Hash::check($request->current_password, auth('admin')->user()->password)) {
        return back()->with('error', 'Current password is incorrect!');
    }

    auth('admin')->user()->update([
        'password' => Hash::make($request->password),
    ]);

    return back()->with('success', 'Password changed successfully!');
}

}
