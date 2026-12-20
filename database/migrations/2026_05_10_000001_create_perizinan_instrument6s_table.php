<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerizinanInstrument6sTable extends Migration
{
    public function up()
    {
        Schema::create('perizinan_instrument6s', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('identity_id')->index();

            // III.G Sumber Daya Manusia (awal: 3 butir)
            // Kepala Puskesmas: 1=Dokter Umum, 2=Dokter Gigi, 3=Sarjana Kesmas, 4=Lainnya (+ teks)
            $table->unsignedTinyInteger('sdm_kepala_jenis')->nullable();
            $table->string('sdm_kepala_lainnya', 500)->nullable();
            // Pelatihan manajemen & update aplikasi: 1=Ya, 0=Tidak
            $table->unsignedTinyInteger('sdm_pelatihan_manajemen')->nullable();
            $table->unsignedTinyInteger('sdm_update_aplikasi')->nullable();

            $table->unsignedSmallInteger('sdm_total_ya')->default(0);
            $table->unsignedSmallInteger('sdm_total_terisi')->default(0);
            $table->decimal('sdm_persentase', 6, 2)->nullable();
            $table->unsignedTinyInteger('sdm_skor')->default(0);

            $table->timestamps();

            $table->unique('identity_id');
            $table->foreign('identity_id')
                ->references('id')
                ->on('perizinan_identities')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_instrument6s');
    }
}
