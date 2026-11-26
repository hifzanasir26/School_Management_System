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
                $table->dropForeign(['subject_id']); // foreign key hatao (agar hai)
                $table->dropColumn('subject_id');    // column delete karo
            }
        });
    }

    public function down(): void
    {
        Schema::table('assign_teacher_to_classes', function (Blueprint $table) {
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade');
        });
    }
};
