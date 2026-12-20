<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDocumentLinkToPerformancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('performances')) {
            Schema::table('performances', function (Blueprint $table) {
                if (!Schema::hasColumn('performances', 'document')) {
                    $table->string('document')->nullable()->after('result_old');
                }
                if (!Schema::hasColumn('performances', 'document_link')) {
                    $table->text('document_link')->nullable()->after('document');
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
                $dropColumns = [];
                foreach (['document', 'document_link'] as $col) {
                    if (Schema::hasColumn('performances', $col)) {
                        $dropColumns[] = $col;
                    }
                }
                if (!empty($dropColumns)) {
                    $table->dropColumn($dropColumns);
                }
            });
        }
    }
}
