<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billings', function (Blueprint $table) {
            $table->id();
            $table->text('bill_id')->nullable();
            $table->text('patient_id')->nullable();
            $table->text('fullname')->nullable();
            $table->text('phone')->nullable();
            $table->text('address')->nullable();
            $table->text('date')->nullable();
            $table->text('doctor_id')->nullable();
            $table->text('item_name')->nullable();
            $table->text('item_id')->nullable();
            $table->text('quantity')->nullable();
            $table->text('unit_price')->nullable();
            $table->text('p_total')->nullable();
            $table->text('sub_total')->nullable();
            $table->text('discount')->nullable();
            $table->text('ref_name')->nullable();
            $table->text('final_total')->nullable();
            $table->text('paid')->nullable();
            $table->text('due')->nullable();
            $table->text('collector_name')->nullable();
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
        Schema::dropIfExists('billings');
    }
}
