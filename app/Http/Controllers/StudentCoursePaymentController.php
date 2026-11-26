<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FeeStructure;
use App\Models\StudentCoursePayment;
use Illuminate\Http\Request;

class StudentCoursePaymentController extends Controller
{
    public function index(Request $request)
    {
        $classes = \App\Models\Classes::all();
        $students = collect();

        $q = StudentCoursePayment::with('student','feeStructure')->latest();

        if ($request->class_id) {
            $students = User::where('role','student')->where('class_id', $request->class_id)->get();
            $q->whereHas('student', fn($s)=> $s->where('class_id', $request->class_id));
        }

        if ($request->student_id) {
            $q->where('student_id', $request->student_id);
        }

        if ($request->status) {
            $q->where('status', $request->status);
        }

        $payments = $q->get();

        return view('admin.payments.index', compact('payments','classes','students','request'));
    }

    public function create()
    {
        $students = User::where('role','student')->get();
        $feeStructures = FeeStructure::with('feeHead','class')->get();
        return view('admin.payments.create', compact('students','feeStructures'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'student_id'=>'required|exists:users,id',
            'fee_structure_id'=>'nullable|exists:fee_structures,id',
            'course_name'=>'nullable|string|max:255',
            'total_fee'=>'required|numeric|min:0',
            'discount'=>'nullable|numeric|min:0',
            'paid_fee'=>'nullable|numeric|min:0',
            'due_date'=>'nullable|date',
            'payment_date'=>'nullable|date',
        ]);

        $total = (float) $r->total_fee;
        $discount = (float) ($r->discount ?? 0);
        $discounted = max(0, $total - $discount);
        $paid = (float) ($r->paid_fee ?? 0);
        $pending = max(0, $discounted - $paid);

        $status = 'pending';
        if ($pending <= 0) $status='paid';
        elseif ($paid > 0) $status='partial';

        $payment = StudentCoursePayment::create([
            'student_id' => $r->student_id,
            'fee_structure_id' => $r->fee_structure_id,
            'course_name' => $r->course_name,
            'total_fee' => $total,
            'discount' => $discount,
            'discounted_fee' => $discounted,
            'paid_fee' => $paid,
            'pending_fee' => $pending,
            'due_date' => $r->due_date,
            'payment_date' => $r->payment_date ?? now(),
            'status' => $status,
            'phone' => $r->phone,
            'father_name' => $r->father_name,
            'note' => $r->note,
            'receipt_no' => 'R'.time().$r->student_id,
        ]);

        return redirect()->route('payments.create')->with('success','Payment recorded.')->with('summary', [
            'total'=>$total,'discount'=>$discount,'discounted'=>$discounted,'paid'=>$paid,'pending'=>$pending
        ]);
    }

    // optional: view single payment
    public function show($id)
    {
        $p = StudentCoursePayment::with('student','feeStructure')->findOrFail($id);
        return view('admin.payments.show', compact('p'));
    }

    // delete if needed
    public function destroy($id)
    {
        StudentCoursePayment::findOrFail($id)->delete();
        return back()->with('success','Deleted');
    }
}
