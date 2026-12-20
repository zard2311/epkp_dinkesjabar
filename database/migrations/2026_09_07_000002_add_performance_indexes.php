<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddPerformanceIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Ensure is_accepted column in perizinan_rtl_uploads
        if (Schema::hasTable('perizinan_rtl_uploads')) {
            if (!Schema::hasColumn('perizinan_rtl_uploads', 'is_accepted')) {
                Schema::table('perizinan_rtl_uploads', function (Blueprint $table) {
                    $table->boolean('is_accepted')->default(false)->after('description');
                });
            }
        }

        // Helper to check index existence
        $hasIndex = function ($table, $indexName) {
            try {
                $indexes = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
                return !empty($indexes);
            } catch (\Exception $e) {
                return false;
            }
        };

        // 2. performances indexes
        if (Schema::hasTable('performances')) {
            Schema::table('performances', function (Blueprint $table) use ($hasIndex) {
                if (!$hasIndex('performances', 'idx_perf_sa_status')) {
                    $table->index(['sa_id', 'status'], 'idx_perf_sa_status');
                }
                if (!$hasIndex('performances', 'idx_perf_i_sa')) {
                    $table->index(['i_id', 'sa_id'], 'idx_perf_i_sa');
                }
            });
        }

        // 3. managements indexes
        if (Schema::hasTable('managements')) {
            Schema::table('managements', function (Blueprint $table) use ($hasIndex) {
                if (!$hasIndex('managements', 'idx_mgmt_sa_status')) {
                    $table->index(['sa_id', 'status'], 'idx_mgmt_sa_status');
                }
                if (!$hasIndex('managements', 'idx_mgmt_i_sa')) {
                    $table->index(['i_id', 'sa_id'], 'idx_mgmt_i_sa');
                }
            });
        }

        // 4. performance_per_regions indexes
        if (Schema::hasTable('performance_per_regions')) {
            Schema::table('performance_per_regions', function (Blueprint $table) use ($hasIndex) {
                if (!$hasIndex('performance_per_regions', 'idx_ppr_year_type_region')) {
                    $table->index(['year', 'type', 'region_id'], 'idx_ppr_year_type_region');
                }
                if (!$hasIndex('performance_per_regions', 'idx_ppr_year_type_i')) {
                    $table->index(['year', 'type', 'i_id'], 'idx_ppr_year_type_i');
                }
            });
        }

        // 5. management_per_regions indexes
        if (Schema::hasTable('management_per_regions')) {
            Schema::table('management_per_regions', function (Blueprint $table) use ($hasIndex) {
                if (!$hasIndex('management_per_regions', 'idx_mpr_year_type_region')) {
                    $table->index(['year', 'type', 'region_id'], 'idx_mpr_year_type_region');
                }
                if (!$hasIndex('management_per_regions', 'idx_mpr_year_type_i')) {
                    $table->index(['year', 'type', 'i_id'], 'idx_mpr_year_type_i');
                }
            });
        }

        // 6. indicators indexes
        if (Schema::hasTable('indicators')) {
            Schema::table('indicators', function (Blueprint $table) use ($hasIndex) {
                if (!$hasIndex('indicators', 'idx_ind_c_sc')) {
                    $table->index(['c_id', 'sc_id'], 'idx_ind_c_sc');
                }
            });
        }

        // 7. indicator_managements indexes
        if (Schema::hasTable('indicator_managements')) {
            Schema::table('indicator_managements', function (Blueprint $table) use ($hasIndex) {
                if (!$hasIndex('indicator_managements', 'idx_ind_mgmt_c_sc')) {
                    $table->index(['c_id', 'sc_id'], 'idx_ind_mgmt_c_sc');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('performances')) {
            Schema::table('performances', function (Blueprint $table) {
                $table->dropIndex('idx_perf_sa_status');
                $table->dropIndex('idx_perf_i_sa');
            });
        }
        if (Schema::hasTable('managements')) {
            Schema::table('managements', function (Blueprint $table) {
                $table->dropIndex('idx_mgmt_sa_status');
                $table->dropIndex('idx_mgmt_i_sa');
            });
        }
        if (Schema::hasTable('performance_per_regions')) {
            Schema::table('performance_per_regions', function (Blueprint $table) {
                $table->dropIndex('idx_ppr_year_type_region');
                $table->dropIndex('idx_ppr_year_type_i');
            });
        }
        if (Schema::hasTable('management_per_regions')) {
            Schema::table('management_per_regions', function (Blueprint $table) {
                $table->dropIndex('idx_mpr_year_type_region');
                $table->dropIndex('idx_mpr_year_type_i');
            });
        }
    }
}
