<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerizinanKelengkapanDocumentsTable extends Migration
{
    public function up()
    {
        Schema::create('perizinan_kelengkapan_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('identity_id');

            $table->string('dokumen_sertifikat_tanah')->nullable();
            $table->string('dokumen_kajian_kelayakan')->nullable();
            $table->string('dokumen_pengelolaan_lingkungan')->nullable();
            $table->string('dokumen_sk_bupati')->nullable();
            $table->string('dokumen_profil_puskesmas')->nullable();
            $table->string('dokumen_penilaian_kinerja')->nullable();

            $table->json('original_filenames')->nullable();

            $table->timestamps();

            $table->unique('identity_id');
            $table->foreign('identity_id')
                ->references('id')->on('perizinan_identities')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_kelengkapan_documents');
    }
}
