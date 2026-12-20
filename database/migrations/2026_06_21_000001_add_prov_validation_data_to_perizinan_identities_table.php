<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProvValidationDataToPerizinanIdentitiesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('perizinan_identities')) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            if (!Schema::hasColumn('perizinan_identities', 'prov_validation_data')) {
                $table->longText('prov_validation_data')->nullable()->after('kabkota_surat_prov_notif_ack_at');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('perizinan_identities')) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            if (Schema::hasColumn('perizinan_identities', 'prov_validation_data')) {
                $table->dropColumn('prov_validation_data');
            }
        });
    }
}
