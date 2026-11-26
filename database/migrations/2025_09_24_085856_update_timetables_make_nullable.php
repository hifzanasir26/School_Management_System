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
             $table->unsignedBigInteger('class_id')->nullable()->change();
            $table->unsignedBigInteger('subject_id')->nullable()->change();
            $table->unsignedBigInteger('day_id')->nullable()->change();
            $table->string('start_time')->nullable()->change();
            $table->string('end_time')->nullable()->change();
            $table->string('room_no')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timetables', function (Blueprint $table) {
             $table->unsignedBigInteger('class_id')->nullable(false)->change();
            $table->unsignedBigInteger('subject_id')->nullable(false)->change();
            $table->unsignedBigInteger('day_id')->nullable(false)->change();
            $table->string('start_time')->nullable(false)->change();
            $table->string('end_time')->nullable(false)->change();
            $table->string('room_no')->nullable(false)->change();
        });
    }
};
