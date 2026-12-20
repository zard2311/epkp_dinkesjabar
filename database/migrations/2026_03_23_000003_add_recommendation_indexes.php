<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRecommendationIndexes extends Migration
{
    public function up()
    {
        // Index pada performances - query 7.157 baris dari 797.125 total
        Schema::table('performances', function (Blueprint $table) {
            if (!$this->indexExists('performances', 'idx_perf_i_deleted')) {
                $table->index(['i_id', 'deleted_at'], 'idx_perf_i_deleted');
            }
            if (!$this->indexExists('performances', 'idx_perf_i_nonactive')) {
                $table->index(['i_id', 'is_nonactive'], 'idx_perf_i_nonactive');
            }
        });

        // Index pada managements - Rule-Based exact match
        Schema::table('managements', function (Blueprint $table) {
            if (!$this->indexExists('managements', 'idx_mgmt_i_val_deleted')) {
                $table->index(['i_id', 'value', 'deleted_at'], 'idx_mgmt_i_val_deleted');
            }
        });

        // Index pada indicators - cluster routing
        Schema::table('indicators', function (Blueprint $table) {
            if (!$this->indexExists('indicators', 'idx_ind_cluster_id')) {
                $table->index(['cluster', 'id'], 'idx_ind_cluster_id');
            }
        });
    }

    public function down()
    {
        Schema::table('performances', function (Blueprint $table) {
            $table->dropIndex('idx_perf_i_deleted');
            $table->dropIndex('idx_perf_i_nonactive');
        });
        Schema::table('managements', function (Blueprint $table) {
            $table->dropIndex('idx_mgmt_i_val_deleted');
        });
        Schema::table('indicators', function (Blueprint $table) {
            $table->dropIndex('idx_ind_cluster_id');
        });
    }

    /**
     * Check if index exists to avoid duplicate index error.
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $indexes = \DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = '{$indexName}'");
        return count($indexes) > 0;
    }
}
