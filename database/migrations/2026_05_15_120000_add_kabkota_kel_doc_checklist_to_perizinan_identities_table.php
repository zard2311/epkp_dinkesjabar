<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKabkotaKelDocChecklistToPerizinanIdentitiesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('perizinan_identities')) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            if (!Schema::hasColumn('perizinan_identities', 'kabkota_kel_doc_checklist')) {
                $table->json('kabkota_kel_doc_checklist')->nullable();
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('perizinan_identities')) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            if (Schema::hasColumn('perizinan_identities', 'kabkota_kel_doc_checklist')) {
                $table->dropColumn('kabkota_kel_doc_checklist');
            }
        });
    }
}
