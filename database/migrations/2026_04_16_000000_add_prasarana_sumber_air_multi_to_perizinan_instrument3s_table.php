<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPrasaranaSumberAirMultiToPerizinanInstrument3sTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('perizinan_instrument3s')) {
            return;
        }

        Schema::table('perizinan_instrument3s', function (Blueprint $table) {
            if (!Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_air_multi')) {
                $table->text('prasarana_sumber_air_multi')->nullable();
            }
            if (!Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_air_lainnya')) {
                $table->string('prasarana_sumber_air_lainnya', 500)->nullable();
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('perizinan_instrument3s')) {
            return;
        }

        Schema::table('perizinan_instrument3s', function (Blueprint $table) {
            if (Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_air_lainnya')) {
                $table->dropColumn('prasarana_sumber_air_lainnya');
            }
            if (Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_air_multi')) {
                $table->dropColumn('prasarana_sumber_air_multi');
            }
        });
    }
}
