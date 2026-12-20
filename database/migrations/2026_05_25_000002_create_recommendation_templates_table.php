<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecommendationTemplatesTable extends Migration
{
    /**
     * Tabel recommendation_templates — Cold Start Fallback Level 2.
     * Menyimpan template rekomendasi terstruktur per sub-kategori + severity.
     * Digunakan ketika Hard Filter pada retrieval_kb menghasilkan 0 kandidat.
     * Dikelola langsung via DB oleh developer (bukan admin panel).
     */
    public function up()
    {
        Schema::create('recommendation_templates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('c_id')->comment('FK logis ke categories.id');
            $table->unsignedInteger('sc_id')->nullable()->comment('FK logis ke sub_categories.id');
            $table->string('category_name', 255)->comment('Nama kategori untuk referensi manusia');
            $table->string('sub_category_name', 255)->nullable()->comment('Nama sub-kategori');
            $table->string('severity_level', 20)->comment('CRITICAL / WARNING / GOOD');
            $table->text('template_condition')->comment('Deskripsi kondisi capaian');
            $table->text('template_action')->comment('Narasi aksi rekomendasi');
            $table->text('template_followup')->comment('Narasi tindak lanjut');
            $table->boolean('is_active')->default(true)->comment('Flag aktif/nonaktif template');
            $table->timestamps();

            $table->index(['c_id', 'sc_id', 'severity_level'], 'idx_tmpl_lookup');
            $table->index('is_active', 'idx_tmpl_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('recommendation_templates');
    }
}
