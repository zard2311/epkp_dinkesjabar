<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProvSuratPermohonanStatusToPerizinanIdentitiesTable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('perizinan_identities')) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            if (! Schema::hasColumn('perizinan_identities', 'kabkota_surat_prov_status')) {
                if (Schema::hasColumn('perizinan_identities', 'kabkota_surat_permohonan_at')) {
                    $table->string('kabkota_surat_prov_status', 40)->nullable()->after('kabkota_surat_permohonan_at');
                } else {
                    $table->string('kabkota_surat_prov_status', 40)->nullable();
                }
            }
            if (! Schema::hasColumn('perizinan_identities', 'kabkota_surat_prov_reviewed_at')) {
                $table->timestamp('kabkota_surat_prov_reviewed_at')->nullable();
            }
            if (! Schema::hasColumn('perizinan_identities', 'kabkota_surat_prov_reviewed_by')) {
                $table->unsignedInteger('kabkota_surat_prov_reviewed_by')->nullable();
            }
            if (! Schema::hasColumn('perizinan_identities', 'kabkota_surat_prov_notif_ack_at')) {
                $table->timestamp('kabkota_surat_prov_notif_ack_at')->nullable();
            }
        });
    }

    public function down()
    {
        if (! Schema::hasTable('perizinan_identities')) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            foreach ([
                'kabkota_surat_prov_status',
                'kabkota_surat_prov_reviewed_at',
                'kabkota_surat_prov_reviewed_by',
                'kabkota_surat_prov_notif_ack_at',
            ] as $col) {
                if (Schema::hasColumn('perizinan_identities', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
