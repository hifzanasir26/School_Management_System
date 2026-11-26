<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assign_teacher_to_classes', function (Blueprint $table) {
            if (Schema::hasColumn('assign_teacher_to_classes', 'subject_id')) {
                $table->dropColumn('subject_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assign_teacher_to_classes', function (Blueprint $table) {
            $table->unsignedBigInteger('subject_id')->nullable();
        });
    }
};
