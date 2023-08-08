<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeathsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deaths', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->text('gender')->nullable();
            $table->string('birth_date')->nullable();
            $table->text('birth_time')->nullable();
            $table->text('address')->nullable();
            $table->string('nationality')->nullable();
            $table->text('religion')->nullable();
            $table->text('date')->nullable();
            $table->integer('doctor_id')->nullable();
            $table->string('cabin_no')->nullable();
            $table->string('bed_no')->nullable();
            $table->text('death_date')->nullable();
            $table->text('death_time')->nullable();
            $table->text('cause')->nullable();
            $table->text('place')->nullable();
            $table->string('death_body_taken')->nullable();
            $table->text('relation')->nullable();
            $table->string('relative_address')->nullable();
            $table->text('relative_phone')->nullable();
            $table->string('relative_nid')->nullable();
            $table->string('issue_date')->nullable();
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
        Schema::dropIfExists('deaths');
    }
}
