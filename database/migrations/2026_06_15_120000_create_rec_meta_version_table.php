<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecMetaVersionTable extends Migration
{
    /**
     * Refresh tracking — no FK dependencies.
     * is_active=1 hanya satu row (dijaga di seeder/runtime, bukan DB constraint).
     */
    public function up()
    {
        $useJson = $this->supportsNativeJson();

        Schema::create('rec_meta_version', function (Blueprint $table) use ($useJson) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->string('version_label', 50)->unique();

            if ($useJson) {
                $table->json('pipeline_config')->comment('snapshot config: threshold, weights, top_n');
            } else {
                $table->longText('pipeline_config')->comment('snapshot config: threshold, weights, top_n');
            }

            $table->unsignedInteger('total_narasi')->default(0);
            $table->unsignedInteger('indicator_covered')->default(0);
            $table->decimal('threshold_value', 4, 3);
            $table->string('kb_master_hash', 64)->nullable()->comment('SHA256 dari kb_master_corpus.xlsx');
            $table->boolean('is_active')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('activated_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_meta_version');
    }

    /**
     * MariaDB < 10.2 tidak punya native JSON — fallback LONGTEXT.
     */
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
