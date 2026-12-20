<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKabkotaPerizinanReviewToPerizinanIdentitiesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('perizinan_identities')) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            if (!Schema::hasColumn('perizinan_identities', 'kabkota_kel_status')) {
                $table->string('kabkota_kel_status', 40)->nullable();
            }
            if (!Schema::hasColumn('perizinan_identities', 'kabkota_kel_catatan')) {
                $table->text('kabkota_kel_catatan')->nullable();
            }
            if (!Schema::hasColumn('perizinan_identities', 'kabkota_kel_reviewed_at')) {
                $table->timestamp('kabkota_kel_reviewed_at')->nullable();
            }
            if (!Schema::hasColumn('perizinan_identities', 'kabkota_kel_reviewed_by')) {
                $table->unsignedInteger('kabkota_kel_reviewed_by')->nullable();
            }
            if (!Schema::hasColumn('perizinan_identities', 'kabkota_surat_permohonan_path')) {
                $table->string('kabkota_surat_permohonan_path', 500)->nullable();
            }
            if (!Schema::hasColumn('perizinan_identities', 'kabkota_surat_permohonan_at')) {
                $table->timestamp('kabkota_surat_permohonan_at')->nullable();
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('perizinan_identities')) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            foreach ([
                'kabkota_kel_status',
                'kabkota_kel_catatan',
                'kabkota_kel_reviewed_at',
                'kabkota_kel_reviewed_by',
                'kabkota_surat_permohonan_path',
                'kabkota_surat_permohonan_at',
            ] as $col) {
                if (Schema::hasColumn('perizinan_identities', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
