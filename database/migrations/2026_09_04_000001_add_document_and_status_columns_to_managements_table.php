<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDocumentAndStatusColumnsToManagementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('managements')) {
            Schema::table('managements', function (Blueprint $table) {
                if (!Schema::hasColumn('managements', 'document')) {
                    $table->string('document')->nullable()->after('value');
                }
                if (!Schema::hasColumn('managements', 'document_link')) {
                    $table->text('document_link')->nullable()->after('document');
                }
                if (!Schema::hasColumn('managements', 'note')) {
                    $table->text('note')->nullable()->after('document_link');
                }
                if (!Schema::hasColumn('managements', 'status')) {
                    $table->integer('status')->default(0)->after('note');
                }
                if (!Schema::hasColumn('managements', 'is_nonactive')) {
                    $table->integer('is_nonactive')->default(0)->after('status');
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
        if (Schema::hasTable('managements')) {
            Schema::table('managements', function (Blueprint $table) {
                $dropColumns = [];
                foreach (['document', 'document_link', 'note', 'status', 'is_nonactive'] as $col) {
                    if (Schema::hasColumn('managements', $col)) {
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
