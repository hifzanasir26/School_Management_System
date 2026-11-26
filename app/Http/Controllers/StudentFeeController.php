<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\FeeStructure;
use App\Models\StudentFee;

class StudentFeeController extends Controller
{
    // 📋 Show list
   public function index(Request $request)
{
    $classes = \App\Models\Classes::all();
    $students = collect();

    // 👉 Filter: sirf wo record show honge jinka is_trashed = 0 ho
    $fees = StudentFee::with(['student', 'feeStructure.class', 'feeStructure.feeHead'])
                ->where('is_trashed', 0)
                ->latest();

    if ($request->class_id) {
        $students = User::where('role', 'student')
            ->where('class_id', $request->class_id)
            ->get();

        $fees->whereHas('student', function ($q) use ($request) {
            $q->where('class_id', $request->class_id);
        });
    }

    if ($request->student_id) {
        $fees->where('student_id', $request->student_id);
    }

    $fees = $fees->get();

    return view('admin.student-fees.index', compact('fees', 'classes', 'students', 'request'));
}


    // 🧾 Show form
    public function create()
    {
        $students = User::where('role', 'student')
            ->select('id', 'name', 'mobno', 'class_id')
            ->get();

        $classes = \App\Models\Classes::select('id', 'name')->get();

        return view('admin.student-fees.create', compact('students', 'classes'));
    }

    // 💾 Store payment
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:classes,id',
            'amount' => 'nullable|numeric|min:0',
        ]);

        $studentId = $request->student_id;
        $student = User::findOrFail($studentId);
        $feeStructure = FeeStructure::where('class_id', $request->class_id)->first();

        if (!$feeStructure) {
            return back()->with('error', 'No fee structure found for this class.');
        }

        $totalFee = $student->decided_fee ?? $feeStructure->total_amount;
        $discount = $request->input('discount', 0);
        $discountedTotal = $totalFee - $discount;
        $amount = $request->filled('amount') ? $request->amount : 0;
        $registrationFee = $request->input('registration_fee', 0);

        // SIRF REGISTRATION FEE
        if ($amount <= 0 && $registrationFee > 0) {
            $studentFee = StudentFee::firstOrCreate(
                [
                    'student_id' => $studentId,
                    'fee_structure_id' => $feeStructure->id,
                ],
                [
                    'amount' => $totalFee,
                    'registration_fee' => $registrationFee,
                    'discount' => $discount,
                    'discounted_total' => $discountedTotal,
                    'status' => 'pending',
                    'paid_amount' => 0,
                    'remaining_amount' => $discountedTotal,
                ]
            );

            $studentFee->registration_fee = $registrationFee;
            $studentFee->save();

            return back()->with('success', 'Registration fee saved successfully!')
                ->with('summary', [
                    'total_fee' => $totalFee,
                    'discount' => $discount,
                    'discounted_total' => $discountedTotal,
                    'paid' => 0,
                    'remaining' => $discountedTotal,
                ]);
        }

        // NORMAL INSTALLMENT
        $studentFee = StudentFee::firstOrCreate(
            [
                'student_id' => $studentId,
                'fee_structure_id' => $feeStructure->id,
            ],
            [
                'amount' => $totalFee,
                'registration_fee' => $registrationFee,
                'discount' => $discount,
                'discounted_total' => $discountedTotal,
                'status' => 'pending',
                'paid_amount' => 0,
                'remaining_amount' => $discountedTotal,
            ]
        );

        $studentFee->registration_fee = $registrationFee;

        $nextInstallment = null;
        for ($i = 1; $i <= 5; $i++) {
            $col = "installment_$i";
            if (empty($studentFee->$col)) {
                $nextInstallment = $col;
                break;
            }
        }

        if (!$nextInstallment) {
            return back()->with('error', 'All 5 installments already filled!');
        }

        $studentFee->$nextInstallment = $amount;

        $paid = 0;
        for ($i = 1; $i <= 5; $i++) {
            $paid += $studentFee->{"installment_$i"} ?? 0;
        }

        $remaining = max($discountedTotal - $paid, 0);
        $status = $remaining <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'pending');

        $studentFee->discount = $discount;
        $studentFee->discounted_total = $discountedTotal;
        $studentFee->paid_amount = $paid;
        $studentFee->remaining_amount = $remaining;
        $studentFee->status = $status;
        $studentFee->payment_date = now();
        $studentFee->save();

        return back()->with('success', "Installment saved in $nextInstallment!")
            ->with('summary', [
                'total_fee' => $totalFee,
                'discount' => $discount,
                'discounted_total' => $discountedTotal,
                'paid' => $paid,
                'remaining' => $remaining,
            ]);
    }

    public function edit($id)
{
$fee = StudentFee::with(['student.studentClass', 'feeStructure.class'])->findOrFail($id);
    $students = User::where('role', 'student')->get();
    $classes = \App\Models\Classes::all();
    $last = null; for ($i = 5; $i >= 1; $i--) { if (!empty($fee->{"installment_$i"})) { $last = $i; break; } }

    return view('admin.student-fees.edit', compact('fee', 'students', 'classes','last'));
}

public function destroy($id)
{
    $fee = StudentFee::findOrFail($id);
    $fee->delete();

    return back()->with('success', 'Fee record deleted successfully!');
}

public function update(Request $request, $id)
{
    $fee = StudentFee::findOrFail($id);

    // Validate updated amounts (nullable)
    $request->validate([
        'registration_fee' => 'nullable|numeric|min:0',
        'installment_1' => 'nullable|numeric|min:0',
        'installment_2' => 'nullable|numeric|min:0',
        'installment_3' => 'nullable|numeric|min:0',
        'installment_4' => 'nullable|numeric|min:0',
        'installment_5' => 'nullable|numeric|min:0',
    ]);

    // ---- IMPORTANT ----
    // Sirf wahi installment update kare jo user ne input me fill ki
    foreach (range(1, 5) as $i) {
        $field = "installment_$i";
        if ($request->filled($field)) {
            $fee->$field = $request->$field;   // new amount
        }
        // agar empty hai to purana data as-it-is rehega!
    }

    // Registration Fee update
    if ($request->filled('registration_fee')) {
        $fee->registration_fee = $request->registration_fee;
    }

    // Discount should never change from edit page
    $discount = $fee->discount ?? 0;

    // Student decided fee or class full fee
    $effectiveTotalFee = $fee->student->decided_fee ?? $fee->feeStructure->total_amount;

    $discountedTotal = $effectiveTotalFee - $discount;

    // Total Paid (after update)
    $paid = 0;
    foreach (range(1, 5) as $i) {
        $paid += $fee->{"installment_$i"} ?? 0;
    }

    // Remaining
    $remaining = max($discountedTotal - $paid, 0);

    // Update values
    $fee->discounted_total = $discountedTotal;
    $fee->paid_amount = $paid;
    $fee->remaining_amount = $remaining;
    $fee->status = $remaining <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'pending');

    $fee->save();

    return redirect()->route('student-fees.index')
        ->with('success', 'Fee record updated successfully!');
}



    // ⚙️ AJAX - Calculate Remaining Fee by Class
    public function getRemaining(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:classes,id',
        ]);

        $student = \App\Models\User::findOrFail($request->student_id);
        $feeStructure = \App\Models\FeeStructure::where('class_id', $request->class_id)
            ->with('class')
            ->first();

        if (!$feeStructure) {
            return response()->json([
                'error' => 'No fee structure found for this class.'
            ], 404);
        }

        $studentFee = \App\Models\StudentFee::where('student_id', $request->student_id)
            ->where('fee_structure_id', $feeStructure->id)
            ->first();

        $alreadyPaid = $studentFee->paid_amount ?? 0;
        $existingDiscount = $studentFee->discount ?? 0;

        $originalTotalFee = $feeStructure->total_amount;
        $effectiveTotalFee = $student->decided_fee ?? $originalTotalFee;

        $payableTotal = $effectiveTotalFee - $existingDiscount;
        $remaining = max($payableTotal - $alreadyPaid, 0);

        return response()->json([
            'student_name' => $student->name,
            'phone' => $student->mobno,
            'class_name' => $feeStructure->class->name ?? '',
            'course_full_fee' => $originalTotalFee,
            'student_decided_fee' => $effectiveTotalFee,
            'discount' => $existingDiscount,
            'already_paid' => $alreadyPaid,
            'remaining' => $remaining,
        ]);
    }

    public function getStudentsByClass($classId)
    {
        $students = \App\Models\User::where('role', 'student')
            ->where('class_id', $classId)
            ->select('id', 'name')
            ->get();

        return response()->json($students);
    }

     
    public function trash($id)
{
    $fee = StudentFee::find($id);

    if (!$fee) {
        return back()->with('error', 'Record not found!');
    }

    // Soft delete manual (database se delete nahi hoga)
    $fee->is_trashed = 1;
    $fee->save();

    return back()->with('success', 'Moved to trash successfully!');
}

}
