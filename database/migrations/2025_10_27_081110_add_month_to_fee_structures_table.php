<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('fee_structures', function (Blueprint $table) {
        $table->string('month')->after('academic_year_id');
    });
}

public function down(): void
{
    Schema::table('fee_structures', function (Blueprint $table) {
        $table->dropColumn('month');
    });
}

};
