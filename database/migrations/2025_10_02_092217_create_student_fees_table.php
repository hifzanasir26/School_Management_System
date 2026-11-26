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
       Schema::create('student_fees', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained('users')->onDelete('cascade'); 
    $table->foreignId('fee_structure_id')->constrained('fee_structures')->onDelete('cascade');
    $table->decimal('amount', 10, 2); 
    $table->decimal('pending_amount', 10, 2)->default(0);
    $table->date('payment_date')->nullable();
    $table->enum('status', ['pending', 'partial', 'paid'])->default('pending');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_fees');
    }
};
