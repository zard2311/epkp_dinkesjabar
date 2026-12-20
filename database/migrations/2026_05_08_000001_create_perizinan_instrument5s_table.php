<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerizinanInstrument5sTable extends Migration
{
    public function up()
    {
        // Jika pernah gagal create (mis. FK error), tabel bisa sudah terbuat sebagian.
        Schema::dropIfExists('perizinan_instrument5s');

        Schema::create('perizinan_instrument5s', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('identity_id')->index();

            // Instrumen Obat (1 butir, 3 opsi)
            // 1 = Seluruh obat (10), 2 = 80%–<100% (5), 3 = <80% (0)
            $table->unsignedTinyInteger('obat_ketersediaan')->nullable();
            $table->unsignedTinyInteger('obat_skor')->default(0);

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
        Schema::dropIfExists('perizinan_instrument5s');
    }
}

