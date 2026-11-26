<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use Illuminate\Http\Request;
use App\Models\Classes;
use App\Models\AcademicYear;
// use App\Models\FeeHead; // ❌ FeeHead hata diya
use App\Models\User; // ✅ student data ke liye

class FeeStructureController extends Controller
{
    public function index()
    {
        $data['classes'] = \App\Models\Classes::all();
        $data['academic_years'] = \App\Models\AcademicYear::all();
        // $data['fee_heads'] = \App\Models\FeeHead::all(); // ❌ FeeHead remove

        // 👇 Student data
        $data['students'] = User::where('role', 'student')
            ->select('id', 'name', 'mobno', 'decided_fee')
            ->get();

        return view('admin.fee-structure.fee-structure', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_year_id' => "required",
            'class_id' => "required",
            // 'fee_head_id' => "required", // ❌ comment
            'student_id' => "required",
            'total_amount' => "required|numeric|min:0",
        ]);

        FeeStructure::create([
            'academic_year_id' => $request->academic_year_id,
            'class_id' => $request->class_id,
            // 'fee_head_id' => $request->fee_head_id, // ❌ comment
            'student_id' => $request->student_id,
            'total_amount' => $request->total_amount,
        ]);

        return redirect()->route('fee-structure.create')->with('success', 'Fee Structure Added Successfully');
    }

   public function read(Request $request)
{
    $feeStructure = FeeStructure::query()
        ->with(['academicYear', 'class', 'student'])
        ->latest();

    // ✅ Filter by Class
    if ($request->filled('class_id')) {
        $feeStructure->where('class_id', $request->get('class_id'));
    }

    // ✅ Filter by Academic Year
    if ($request->filled('academic_year_id')) {
        $feeStructure->where('academic_year_id', $request->get('academic_year_id'));
    }

    // ✅ NEW: Filter by Student
    if ($request->filled('student_id')) {
        $feeStructure->where('student_id', $request->get('student_id'));
    }

    $data['feeStructure'] = $feeStructure->get();

    // Dropdown Data
    $data['classes'] = Classes::all();
    $data['academic_years'] = AcademicYear::all();
    $data['students'] = User::where('role', 'student')
        ->select('id', 'name', 'mobno', 'decided_fee')
        ->get();

    return view('admin.fee-structure.fee-structure_list', $data);
}


    public function delete($id)
    {
        $data = FeeStructure::findOrFail($id);
        $data->delete();
        return redirect()->route('fee-structure.read')->with('success', 'Fee Structure Deleted Successfully');
    }

    public function edit($id)
    {
        $data['fee'] = FeeStructure::findOrFail($id);
        $data['classes'] = Classes::all();
        $data['academic_years'] = AcademicYear::all();
        // $data['fee_heads'] = FeeHead::all(); // ❌ removed
        $data['students'] = User::where('role', 'student')
            ->select('id', 'name', 'mobno', 'decided_fee')
            ->get();
        return view('admin.fee-structure.edit-fee-structure', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'academic_year_id' => "required",
            'class_id' => "required",
            // 'fee_head_id' => "required", // ❌ comment
            'student_id' => "required",
            'total_amount' => "required|numeric|min:0",
        ]);

        $fee = FeeStructure::findOrFail($id);
        $fee->academic_year_id = $request->academic_year_id;
        $fee->class_id = $request->class_id;
        // $fee->fee_head_id = $request->fee_head_id; // ❌ comment
        $fee->student_id = $request->student_id;
        $fee->total_amount = $request->total_amount;
        $fee->save();

        return redirect()->route('fee-structure.read')->with('success', 'Fee Structure Updated Successfully');
    }

    public function getStudentMonths($id)
    {
        $student = User::findOrFail($id);
        $months = [];

        if (!empty($student->months)) {
            $decoded = json_decode($student->months, true);
            if (is_array($decoded)) {
                $months = $decoded;
            } else {
                $months = explode(',', $student->months);
            }
        }

        return response()->json($months);
    }
       public function trash($id){
        FeeStructure::find($id)->delete();

        return redirect()->route('fee-structure.read')->with('success', 'Fee Structure deleted successfully');
    }
}
