<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerizinanProvValidationsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('perizinan_prov_validations')) {
            return;
        }

        Schema::create('perizinan_prov_validations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('identity_id');
            $table->integer('instrumen_no')->nullable();
            $table->longText('validation_answers')->nullable();
            $table->integer('total_ya')->default(0);
            $table->integer('total_terisi')->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->unsignedInteger('validated_by')->nullable();
            $table->timestamps();

            $table->foreign('identity_id')
                ->references('id')
                ->on('perizinan_identities')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_prov_validations');
    }
}
