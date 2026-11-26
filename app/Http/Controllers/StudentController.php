<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\StudentWelcomeEmail; // Naya banayenge

class StudentController extends Controller
{
    public function index()
    {
        $data['classes'] = Classes::all();
        $data['academic_years'] = AcademicYear::all();
        // Aap chahein to yahan batch ka static array bhi bhej sakti hain
        $data['batches'] = ['First Batch', 'Second Batch', 'Third Batch', 'Evening Batch', 'Morning Batch'];
        return view('admin.student.student', $data);
    }

    public function store(Request $request)
{
    $request->validate([
        'academic_year_id' => "required",
        'class_id' => "required",
        'name' => "required",
        'father_name' => "required",
        'admission_date' => "required",
        'dob' => "required",
        'mobno' => "required",
        'cnic' => "required|string|max:15",
        'decided_fee' => 'nullable|numeric|min:0',
        'email' => "required|email|unique:users,email",
        'password' => "required",
        'batch' => "required|string|max:50",
    ]);

    // Auto Student ID (Optional - agar nahi hai to)
    $lastStudent = User::where('role', 'student')->latest()->first();
    // $admission_no = $lastStudent ? 'STD-' . str_pad($lastStudent->id + 1, 3, '0', STR_PAD_LEFT) : 'STD-001';

    $user = new User();
    $user->fill($request->except('months'));
    $user->password = Hash::make($request->password);
    $user->role = 'student';
    $user->months = $request->months ? json_encode($request->months) : null;
    $user->batch = $request->batch;
    // $user->admission_no = $admission_no; // ← NAYA FIELD ADD KIYA
    $user->save();

    // EMAIL SEND
    Mail::to($user->email)->send(new StudentWelcomeEmail($user, $request->password));

    return redirect()->route('student.create')->with('success', 'Student Added! Login details sent to email.');
}

    public function read(Request $request)
    {
        $query = User::with(['studentClass', 'studentAcademicYear'])
            ->where('role', 'student')
            ->latest('id');

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('batch')) {
            $query->where('batch', $request->batch);
        }

        $monthOrder = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        if ($request->filled('start_month') && $request->filled('end_month')) {
            $startIndex = array_search($request->start_month, $monthOrder);
            $endIndex = array_search($request->end_month, $monthOrder);

            if ($startIndex !== false && $endIndex !== false && $endIndex >= $startIndex) {
                $selectedRange = array_slice($monthOrder, $startIndex, $endIndex - $startIndex + 1);

                $query->where(function ($q) use ($selectedRange) {
                    foreach ($selectedRange as $month) {
                        $q->orWhereJsonContains('months', $month);
                    }
                });
            }
        }

        $students = $query->get();

        $data['students'] = $students;
        $data['academic_year'] = AcademicYear::all();
        $data['classes'] = Classes::all();
        $data['months'] = $monthOrder;
        $data['batches'] = ['First Batch', 'Second Batch', 'Third Batch', 'Evening Batch', 'Morning Batch'];

        return view('admin.student.student_list', $data);
    }

    public function edit($id)
    {
        $data['classes'] = Classes::all();
        $data['academic_years'] = AcademicYear::all();
        $data['batches'] = ['First Batch', 'Second Batch', 'Third Batch', 'Evening Batch', 'Morning Batch'];
        $data['student'] = User::find($id);
        return view('admin.student.edit_student', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'batch' => "required|string|max:50",
        ]);

        $user = User::find($id);
        $user->fill($request->except('months'));
        $user->months = $request->months ? json_encode($request->months) : null;
        $user->batch = $request->batch;
        $user->role = 'student';
        $user->update();

        return redirect()->route('student.read')->with('success', 'Student Updated Successfully');
    }

    public function delete($id)
    {
        $student = User::find($id);
        $student->delete();
        return redirect()->route('student.read')->with('success', 'Student Deleted Successfully');
    }

    public function checkEmail(Request $request)
    {
        $exists = User::where('email', $request->email)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function trash($id)
    {
        User::find($id)->delete();
        return redirect()->route('student.read')->with('success', 'Student deleted successfully');
    }
}
