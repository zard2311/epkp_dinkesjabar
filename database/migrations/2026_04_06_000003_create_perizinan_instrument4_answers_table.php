<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerizinanInstrument4AnswersTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('perizinan_instrument4_answers')) {
            return;
        }

        Schema::create('perizinan_instrument4_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('identity_id');
            $table->unsignedInteger('question_no');
            $table->tinyInteger('value')->nullable();

            $table->timestamps();

            $table->foreign('identity_id')->references('id')->on('perizinan_identities')->onDelete('cascade');
            $table->unique(['identity_id', 'question_no']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_instrument4_answers');
    }
}
