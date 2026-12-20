<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMidtransTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('midtrans_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status_code');
            $table->string('status_message');
            $table->string('order_id');
            $table->unsignedInteger('gross_amount');
            $table->string('payment_type');
            $table->dateTime('transaction_time');
            $table->string('bank');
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
        Schema::dropIfExists('midtrans_logs');
    }
}
