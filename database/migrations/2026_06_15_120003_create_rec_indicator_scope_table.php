<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecIndicatorScopeTable extends Migration
{
    /**
     * Flag universal/specific per strategi KB.
     * FK → rec_kb_strategies, indicators.
     */
    public function up()
    {
        $useJson = $this->supportsNativeJson();

        Schema::create('rec_indicator_scope', function (Blueprint $table) use ($useJson) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('kb_strategy_id');
            $table->unsignedBigInteger('indicator_id')->nullable()->comment('NULL jika universal');
            $table->boolean('is_universal')->default(false);

            if ($useJson) {
                $table->json('cluster_scope')->nullable()->comment('e.g. [2,3] kalau strategi ini untuk cluster 2 dan 3');
            } else {
                $table->longText('cluster_scope')->nullable()->comment('e.g. [2,3] kalau strategi ini untuk cluster 2 dan 3');
            }

            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->unique(['kb_strategy_id', 'indicator_id'], 'uq_strategy_indicator');

            $table->foreign('kb_strategy_id', 'fk_scope_strategy')
                ->references('id')->on('rec_kb_strategies')
                ->onDelete('cascade');
            $table->foreign('indicator_id', 'fk_scope_indicator')
                ->references('id')->on('indicators')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_indicator_scope');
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
