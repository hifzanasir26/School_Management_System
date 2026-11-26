<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fee_structures', function (Blueprint $table) {
            // 👇 Pehle check karein ke column exist karta hai ya nahi
            if (!Schema::hasColumn('fee_structures', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->default(0)->after('fee_head_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fee_structures', function (Blueprint $table) {
            if (Schema::hasColumn('fee_structures', 'total_amount')) {
                $table->dropColumn('total_amount');
            }
        });
    }
};
