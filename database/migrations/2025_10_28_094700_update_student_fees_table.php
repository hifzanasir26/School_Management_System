<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('student_fees', function (Blueprint $table) {
        // ✅ Only rename if pending_amount exists and remaining_amount does NOT exist
        if (Schema::hasColumn('student_fees', 'pending_amount') && 
            !Schema::hasColumn('student_fees', 'remaining_amount')) {
            $table->renameColumn('pending_amount', 'remaining_amount');
        }

        if (!Schema::hasColumn('student_fees', 'paid_amount')) {
            $table->decimal('paid_amount', 10, 2)->default(0)->after('amount');
        }

        if (!Schema::hasColumn('student_fees', 'discount')) {
            $table->decimal('discount', 10, 2)->default(0)->after('fee_structure_id');
        }

        if (!Schema::hasColumn('student_fees', 'discounted_total')) {
            $table->decimal('discounted_total', 10, 2)->nullable()->after('discount');
        }
    });
}

};
