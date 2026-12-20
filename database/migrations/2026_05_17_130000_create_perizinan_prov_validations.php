<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerizinanProvValidations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('perizinan_prov_validations')) {
            Schema::create('perizinan_prov_validations', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('identity_id');
                $table->integer('instrumen_no');
                $table->longText('validation_answers')->nullable();
                $table->integer('total_ya')->default(0);
                $table->integer('total_terisi')->default(0);
                $table->double('percentage', 8, 2)->default(0.00);
                $table->unsignedInteger('validated_by')->nullable();
                $table->timestamps();

                $table->index('identity_id');
                $table->index('instrumen_no');

                $table->foreign('identity_id')
                      ->references('id')
                      ->on('perizinan_identities')
                      ->onDelete('cascade');

                $table->foreign('validated_by')
                      ->references('id')
                      ->on('admins')
                      ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('perizinan_prov_validations');
    }
}
