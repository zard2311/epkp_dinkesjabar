<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerizinanIdentitiesTable extends Migration
{
    public function up()
    {
        Schema::create('perizinan_identities', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('admin_id');
            $table->integer('year');

            // a. IDENTITAS PENGISI
            $table->string('nama_pengisi');
            $table->string('no_hp_pengisi')->nullable();
            $table->date('tanggal_pengisian')->nullable();

            // b. IDENTITAS PUSKESMAS
            $table->string('nama_puskesmas');
            $table->string('nomor_registrasi')->nullable();
            $table->date('tanggal_pendirian')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten_kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('telepon_puskesmas')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();

            $table->timestamps();

            $table->foreign('admin_id')
                  ->references('id')->on('admins')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_identities');
    }
}