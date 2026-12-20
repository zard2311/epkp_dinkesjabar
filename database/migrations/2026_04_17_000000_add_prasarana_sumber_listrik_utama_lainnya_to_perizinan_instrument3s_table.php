<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPrasaranaSumberListrikUtamaLainnyaToPerizinanInstrument3sTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('perizinan_instrument3s')) {
            return;
        }

        Schema::table('perizinan_instrument3s', function (Blueprint $table) {
            if (!Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_listrik_utama_lainnya')) {
                $table->string('prasarana_sumber_listrik_utama_lainnya', 500)->nullable();
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('perizinan_instrument3s')) {
            return;
        }

        Schema::table('perizinan_instrument3s', function (Blueprint $table) {
            if (Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_listrik_utama_lainnya')) {
                $table->dropColumn('prasarana_sumber_listrik_utama_lainnya');
            }
        });
    }
}
