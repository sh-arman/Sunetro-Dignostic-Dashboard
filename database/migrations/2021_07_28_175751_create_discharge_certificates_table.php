<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDischargeCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discharge_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('p_id')->nullable();
            $table->string('name')->nullable();
            $table->text('gender')->nullable();
            $table->string('age')->nullable();
            $table->string('g_name')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->text('relation')->nullable();
            $table->integer('doctor_id')->nullable();
            $table->string('cabin_no')->nullable();
            $table->text('addmission_date')->nullable();
            $table->text('addmission_time')->nullable();
            $table->text('discharge_date')->nullable();
            $table->text('discharge_time')->nullable();
            $table->text('diagnosis')->nullable();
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
        Schema::dropIfExists('discharge_certificates');
    }
}
