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
    Schema::table('fee_structures', function (Blueprint $table) {
        if (Schema::hasColumn('fee_structures', 'month')) {
            $table->dropColumn('month');
        }
    });
}

public function down()
{
    Schema::table('fee_structures', function (Blueprint $table) {
        $table->string('month')->nullable();
    });
}

};
