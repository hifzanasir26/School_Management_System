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
        Schema::table('timetables', function (Blueprint $table) {
            // Add batch column after class_id
            if (!Schema::hasColumn('timetables', 'batch')) {
                $table->string('batch')->nullable()->after('class_id'); 
                // Example values: "First Batch", "Second Batch", etc.
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timetables', function (Blueprint $table) {
            // Remove batch column if migration is rolled back
            if (Schema::hasColumn('timetables', 'batch')) {
                $table->dropColumn('batch');
            }
        });
    }
};
