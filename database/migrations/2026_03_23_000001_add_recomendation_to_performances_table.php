<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRecomendationToPerformancesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('performances', 'recomendation')) {
            Schema::table('performances', function (Blueprint $table) {
                $table->text('recomendation')->nullable()->after('result');
            });
        }

        // Tambah note jika belum ada
        if (!Schema::hasColumn('performances', 'note')) {
            Schema::table('performances', function (Blueprint $table) {
                $table->text('note')->nullable()->after('recomendation');
            });
        }

        // Tambah is_nonactive jika belum ada
        if (!Schema::hasColumn('performances', 'is_nonactive')) {
            Schema::table('performances', function (Blueprint $table) {
                $table->integer('is_nonactive')->default(0)->after('note');
            });
        }

        // Tambah status jika belum ada
        if (!Schema::hasColumn('performances', 'status')) {
            Schema::table('performances', function (Blueprint $table) {
                $table->integer('status')->default(0)->after('is_nonactive');
            });
        }

        // Tambah result_old jika belum ada
        if (!Schema::hasColumn('performances', 'result_old')) {
            Schema::table('performances', function (Blueprint $table) {
                $table->double('result_old')->nullable()->after('result');
            });
        }
    }

    public function down()
    {
        Schema::table('performances', function (Blueprint $table) {
            $table->dropColumn('recomendation');
        });
    }
}
