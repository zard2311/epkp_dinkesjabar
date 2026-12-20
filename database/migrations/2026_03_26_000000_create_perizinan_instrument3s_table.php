<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePerizinanInstrument3sTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('perizinan_instrument3s')) {
            return;
        }

        Schema::create('perizinan_instrument3s', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('identity_id');

            // III.D PRASARANA PUSKESMAS (Ya=1, Tidak=0)
            $table->tinyInteger('prasarana_q1')->nullable();
            $table->tinyInteger('prasarana_q2')->nullable();
            $table->tinyInteger('prasarana_q3')->nullable();
            $table->tinyInteger('prasarana_q4')->nullable();
            $table->tinyInteger('prasarana_q5')->nullable();
            $table->tinyInteger('prasarana_q6')->nullable();
            $table->tinyInteger('prasarana_q7')->nullable();
            $table->tinyInteger('prasarana_q8')->nullable();
            $table->tinyInteger('prasarana_q9')->nullable();
            $table->tinyInteger('prasarana_q10')->nullable();
            $table->tinyInteger('prasarana_q11')->nullable();
            $table->tinyInteger('prasarana_q12')->nullable();
            $table->tinyInteger('prasarana_q13')->nullable();
            $table->tinyInteger('prasarana_q14')->nullable();
            $table->tinyInteger('prasarana_q15')->nullable();
            $table->tinyInteger('prasarana_q16')->nullable();
            $table->tinyInteger('prasarana_q17')->nullable();
            $table->tinyInteger('prasarana_q18')->nullable();
            $table->tinyInteger('prasarana_q19')->nullable();
            $table->tinyInteger('prasarana_q20')->nullable();
            $table->tinyInteger('prasarana_q21')->nullable();
            $table->tinyInteger('prasarana_q22')->nullable();
            $table->tinyInteger('prasarana_q23')->nullable();
            $table->tinyInteger('prasarana_q24')->nullable();
            $table->tinyInteger('prasarana_q25')->nullable();
            $table->tinyInteger('prasarana_q26')->nullable();
            $table->tinyInteger('prasarana_q27')->nullable();
            $table->tinyInteger('prasarana_q28')->nullable();
            $table->tinyInteger('prasarana_q29')->nullable();
            $table->tinyInteger('prasarana_q30')->nullable();
            $table->tinyInteger('prasarana_q31')->nullable();
            $table->tinyInteger('prasarana_q32')->nullable();
            $table->tinyInteger('prasarana_q33')->nullable();
            $table->tinyInteger('prasarana_q34')->nullable();
            $table->tinyInteger('prasarana_q35')->nullable();
            $table->tinyInteger('prasarana_q36')->nullable();
            $table->tinyInteger('prasarana_q37')->nullable();
            $table->tinyInteger('prasarana_q38')->nullable();
            $table->tinyInteger('prasarana_q39')->nullable();
            $table->tinyInteger('prasarana_q40')->nullable();
            $table->tinyInteger('prasarana_q41')->nullable();
            $table->tinyInteger('prasarana_q42')->nullable();
            $table->tinyInteger('prasarana_q43')->nullable();
            $table->tinyInteger('prasarana_q44')->nullable();
            $table->tinyInteger('prasarana_q45')->nullable();
            $table->tinyInteger('prasarana_q46')->nullable();
            $table->tinyInteger('prasarana_q47')->nullable();
            $table->tinyInteger('prasarana_q48')->nullable();
            $table->tinyInteger('prasarana_q49')->nullable();
            $table->tinyInteger('prasarana_q50')->nullable();
            $table->tinyInteger('prasarana_q51')->nullable();
            $table->tinyInteger('prasarana_q52')->nullable();
            $table->tinyInteger('prasarana_q53')->nullable();
            $table->tinyInteger('prasarana_q54')->nullable();
            $table->tinyInteger('prasarana_q55')->nullable();
            $table->tinyInteger('prasarana_q56')->nullable();
            $table->tinyInteger('prasarana_q57')->nullable();
            $table->tinyInteger('prasarana_q58')->nullable();
            $table->tinyInteger('prasarana_q59')->nullable();
            $table->tinyInteger('prasarana_q60')->nullable();
            $table->tinyInteger('prasarana_q61')->nullable();
            $table->tinyInteger('prasarana_q62')->nullable();
            $table->tinyInteger('prasarana_q63')->nullable();
            $table->tinyInteger('prasarana_q64')->nullable();
            $table->tinyInteger('prasarana_q65')->nullable();
            $table->tinyInteger('prasarana_q66')->nullable();
            $table->tinyInteger('prasarana_q67')->nullable();

            // Detail non-boolean (untuk info, skoring tetap pakai prasarana_q*)
            $table->tinyInteger('prasarana_sumber_air_bersih')->nullable(); // 1..3
            $table->string('prasarana_sumber_air_lainnya', 500)->nullable(); // teks jika pilih "Lainnya"
            $table->tinyInteger('prasarana_sumber_listrik_utama')->nullable(); // 1..6
            $table->string('prasarana_sumber_listrik_utama_lainnya', 500)->nullable(); // teks jika pilih "Lainnya"
            $table->integer('prasarana_kekuatan_daya_pln')->nullable();
            $table->tinyInteger('prasarana_sumber_listrik_cadangan')->nullable(); // 1..2
            $table->integer('prasarana_kekuatan_daya_cadangan')->nullable();

            $table->integer('prasarana_mobil_jenazah_jumlah')->nullable();
            $table->integer('prasarana_roda2_jumlah')->nullable();

            // Rekap dan skor
            $table->integer('prasarana_total_ya')->default(0);
            $table->integer('prasarana_total_terisi')->default(0);
            $table->decimal('prasarana_persentase', 5, 2)->default(0);
            // 0 / 5 / 10 sesuai parameter prasarana
            $table->tinyInteger('prasarana_skor')->default(0);

            $table->timestamps();

            $table->foreign('identity_id')->references('id')->on('perizinan_identities')->onDelete('cascade');
            $table->unique('identity_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_instrument3s');
    }
}

