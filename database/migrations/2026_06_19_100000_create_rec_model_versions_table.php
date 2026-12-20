<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Shared model versioning — Cluster 1 (TF-IDF manajemen) & Cluster 2-5 (Path C).
 * Cluster 2-5 tetap boleh memakai rec_meta_version; tabel ini untuk scope baru.
 */
class CreateRecModelVersionsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('rec_model_versions')) {
            return;
        }

        $useJson = $this->supportsNativeJson();

        Schema::create('rec_model_versions', function (Blueprint $table) use ($useJson) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->string('cluster_scope', 10)->comment("'1' = manajemen, '2-5' = program");
            $table->string('version_label', 50);

            if ($useJson) {
                $table->json('pipeline_config');
            } else {
                $table->longText('pipeline_config');
            }

            $table->string('kb_master_hash', 64)->nullable();
            $table->unsignedInteger('total_scenarios')->default(0);
            $table->unsignedInteger('total_vocabulary')->default(0);
            $table->decimal('threshold_value', 4, 3)->default(0.100);
            $table->boolean('is_active')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('activated_at')->nullable();

            $table->unique(['cluster_scope', 'version_label'], 'uq_cluster_version');
            $table->index('cluster_scope', 'idx_cluster_scope');
            $table->index('is_active', 'idx_is_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_model_versions');
    }

    private function supportsNativeJson(): bool
    {
        try {
            $row = DB::selectOne('SELECT VERSION() as version_string');
            if (!$row || empty($row->version_string)) {
                return true;
            }
            $version = $row->version_string;
        } catch (\Exception $e) {
            return true;
        }

        if (preg_match('/MariaDB/i', $version) && preg_match('/^(\d+)\.(\d+)/', $version, $matches)) {
            return (int) $matches[1] > 10
                || ((int) $matches[1] === 10 && (int) $matches[2] >= 2);
        }

        return true;
    }
}
