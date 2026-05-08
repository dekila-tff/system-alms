<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_records', function (Blueprint $table) {
            $table->bigIncrements('record_id');
            $table->unsignedBigInteger('employee_id')->nullable()->index();
            $table->integer('leave_year')->nullable()->index();
            $table->decimal('base_leave', 5, 2)->default(0);
            $table->decimal('carried_forward', 5, 2)->default(0);
            $table->decimal('total_leave', 6, 2)->default(0);
            $table->decimal('used_leave', 6, 2)->default(0);
            $table->decimal('carry_limit', 6, 2)->nullable();
            $table->timestamps();

            // no foreign key added by default to avoid migration ordering issues
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leave_records');
    }
};
