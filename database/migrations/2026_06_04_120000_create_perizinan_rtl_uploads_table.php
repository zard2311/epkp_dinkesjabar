<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerizinanRtlUploadsTable extends Migration
{
    public function up()
    {
        Schema::create('perizinan_rtl_uploads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('identity_id');
            $table->unsignedInteger('rtl_index');
            $table->enum('type', ['dokumen', 'foto', 'lampiran']);
            $table->string('file_path');
            $table->string('original_filename');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('identity_id')
                  ->references('id')
                  ->on('perizinan_identities')
                  ->onDelete('cascade');

            $table->index(['identity_id', 'rtl_index']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_rtl_uploads');
    }
}
