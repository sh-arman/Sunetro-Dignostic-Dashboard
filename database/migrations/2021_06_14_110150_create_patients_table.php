<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name')->nullable();
            $table->string('phone')->nullable();
            $table->text('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('email')->nullable();
            $table->string('nid')->nullable();
            $table->text('blood_group')->nullable();
            $table->string('picture')->nullable();
            $table->text('address')->nullable();
            $table->string('guardian_name')->nullable();
            $table->text('g_relation')->nullable();
            $table->string('g_phone')->nullable();
            $table->string('g_nid')->nullable();
            $table->text('pre_address')->nullable();
            $table->text('per_address')->nullable();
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
        Schema::dropIfExists('patients');
    }
}
