<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMidtransTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('midtrans_logs', function (Blueprint $table) {
            $table->string('status_code')->nullable()->change();
            $table->string('status_message')->nullable()->change();
            $table->string('order_id')->nullable()->change();
            $table->unsignedInteger('gross_amount')->nullable()->change();
            $table->string('payment_type')->nullable()->change();
            $table->dateTime('transaction_time')->nullable()->change();
            $table->string('bank')->nullable()->change();
            
            $table->string('transaction_status')->after('status_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('midtrans_logs', function (Blueprint $table) {
            //
        });
    }
}
