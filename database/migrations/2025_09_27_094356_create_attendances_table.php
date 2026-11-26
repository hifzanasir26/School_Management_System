<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Student & Class Info
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade'); 
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');

            // Attendance Details
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'leave'])->default('present');
            $table->string('reason')->nullable();

            // Extra Fields
            $table->boolean('is_late')->default(false);
            $table->time('marked_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
