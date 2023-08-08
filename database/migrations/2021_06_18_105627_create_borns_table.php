<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBornsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borns', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->text('gender')->nullable();
            $table->string('mother_patient_id')->nullable();
            $table->string('birth_date')->nullable();
            $table->text('birth_time')->nullable();
            $table->string('m_name')->nullable();
            $table->string('m_nid')->nullable();
            $table->string('m_nationality')->nullable();
            $table->string('m_religion')->nullable();
            $table->string('f_name')->nullable();
            $table->string('f_nid')->nullable();
            $table->string('f_nationality')->nullable();
            $table->string('f_religion')->nullable();
            $table->string('c_date')->nullable();
            $table->text('pre_address')->nullable();
            $table->text('per_address')->nullable();

            $table->text('pre_village')->nullable();
            $table->text('pre_p_o')->nullable();
            $table->text('pre_upazila')->nullable();
            $table->text('pre_district')->nullable();

            $table->text('per_village')->nullable();
            $table->text('per_p_o')->nullable();
            $table->text('per_upazila')->nullable();
            $table->text('per_district')->nullable();

            $table->text('weight')->nullable();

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
        Schema::dropIfExists('borns');
    }
}
