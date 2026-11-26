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
    Schema::table('student_fees', function (Blueprint $table) {
        $table->decimal('installment_1', 10, 2)->nullable()->after('amount');
        $table->decimal('installment_2', 10, 2)->nullable();
        $table->decimal('installment_3', 10, 2)->nullable();
        $table->decimal('installment_4', 10, 2)->nullable();
        $table->decimal('installment_5', 10, 2)->nullable();
    });
}

public function down()
{
    Schema::table('student_fees', function (Blueprint $table) {
        $table->dropColumn([
            'installment_1',
            'installment_2',
            'installment_3',
            'installment_4',
            'installment_5'
        ]);
    });
}

};
