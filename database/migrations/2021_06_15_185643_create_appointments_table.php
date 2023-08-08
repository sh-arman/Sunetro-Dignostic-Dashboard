<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('doctor_id')->nullable();
            $table->string('dept_id')->nullable();
            $table->string('app_date')->nullable();
            $table->string('patient_id')->nullable();
            $table->string('fullname')->nullable();
            $table->string('age')->nullable();
            $table->text('gender')->nullable();
            $table->string('phone')->nullable();
            $table->string('problem')->nullable();
            $table->string('address')->nullable();
            $table->string('bp')->nullable();
            $table->string('priority')->nullable();

            $table->string('room_no')->nullable();
            $table->string('sl')->nullable();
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
        Schema::dropIfExists('appointments');
    }
}
