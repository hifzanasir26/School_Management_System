<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_fees', function (Blueprint $table) {
            if (!Schema::hasColumn('student_fees', 'discount')) {
                $table->decimal('discount', 10, 2)->default(0)->after('amount');
            }

            if (!Schema::hasColumn('student_fees', 'discounted_total')) {
                $table->decimal('discounted_total', 10, 2)->nullable()->after('discount');
            }

            if (!Schema::hasColumn('student_fees', 'paid_amount')) {
                $table->decimal('paid_amount', 10, 2)->default(0)->after('discounted_total');
            }

            if (!Schema::hasColumn('student_fees', 'remaining_amount')) {
                $table->decimal('remaining_amount', 10, 2)->nullable()->after('paid_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_fees', function (Blueprint $table) {
            if (Schema::hasColumn('student_fees', 'discount')) {
                $table->dropColumn('discount');
            }

            if (Schema::hasColumn('student_fees', 'discounted_total')) {
                $table->dropColumn('discounted_total');
            }

            if (Schema::hasColumn('student_fees', 'paid_amount')) {
                $table->dropColumn('paid_amount');
            }

            if (Schema::hasColumn('student_fees', 'remaining_amount')) {
                $table->dropColumn('remaining_amount');
            }
        });
    }
};
