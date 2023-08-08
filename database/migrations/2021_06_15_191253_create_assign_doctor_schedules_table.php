<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignDoctorSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('doctor_id')->nullable();
            $table->string('doctor_schedule')->nullable();
            $table->string('from_date')->nullable();
            $table->string('to_date')->nullable();
            $table->text('from_time')->nullable();
            $table->string('to_time')->nullable();
            $table->string('room_no')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assign_doctor_schedules');
    }
}
