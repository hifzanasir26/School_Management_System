<?php

namespace App\Http\Controllers;

use App\Models\StudentFee;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;


class VoucherController extends Controller
{
    // 💰 Paid / Submitted Fee Voucher (Receipt)
  
   public function submitted($id)
{
    $p = StudentFee::with(['student', 'feeStructure.feeHead', 'feeStructure.class'])
        ->findOrFail($id);

    // If no payment_date exists, assume current date
    $paymentDate = $p->payment_date ? \Carbon\Carbon::parse($p->payment_date) : now();

    // Add 1 month to show "Next Fee Date"
    $p->next_fee_date = $paymentDate->copy()->addMonth();

    return Pdf::loadView('admin.student-fees.voucher_submitted', compact('p'))
              ->download("voucher_submitted_{$p->id}.pdf");
}


    // ⏳ Pending Fee Voucher (Reminder)
   public function pending($id)
{
    $p = StudentFee::with(['student', 'feeStructure.feeHead', 'feeStructure.class'])
        ->findOrFail($id);

    // If voucher issued today, due after 7 days
    $voucherDate = now();
    $p->voucher_date = $voucherDate;
    $p->last_date_to_submit = $voucherDate->copy()->addDays(3);

    return Pdf::loadView('admin.student-fees.voucher_pending', compact('p'))
              ->download("voucher_pending_{$p->id}.pdf");
}

 public function generateAllPending()
    {
        $pendingFees = StudentFee::with([
                'student',
                'feeStructure.feeHead',
                'feeStructure.class',
            ])
            ->where('status', '!=', 'paid')
            ->get()
            ->map(function ($p) {
                // If last_date_to_submit not set, calculate it dynamically (7 days after today)
                $p->last_date_to_submit = $p->last_date_to_submit
                    ? Carbon::parse($p->last_date_to_submit)
                    : (now()->copy()->addDays(7));

                return $p;
            });

        if ($pendingFees->isEmpty()) {
            return back()->with('error', 'No pending vouchers found.');
        }

        $pdf = Pdf::loadView('admin.student-fees.all_pending_pdf', compact('pendingFees'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download('All_Pending_Vouchers.pdf');
    }


}
