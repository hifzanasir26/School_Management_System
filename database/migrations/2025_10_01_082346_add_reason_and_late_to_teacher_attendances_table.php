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
    Schema::table('teacher_attendances', function (Blueprint $table) {
        $table->string('reason')->nullable()->after('status');
        $table->boolean('late')->default(false)->after('reason');
    });
}

public function down()
{
    Schema::table('teacher_attendances', function (Blueprint $table) {
        $table->dropColumn(['reason', 'late']);
    });
}

};
