<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Instrumen 4: blok AP (Ruang Tindakan) memakai indeks yang bentrok dengan butir terakhir AO (Rape kit) di question_no 888.
 * Form sudah digeser (+1 untuk semua butir mulai bekas AP item 2 dst.). Migrasi ini menyesuaikan baris jawaban yang sudah tersimpan.
 */
class ShiftPerizinanInstrument4AnswerQuestionNosAfter888 extends Migration
{
    private const PHASE = 20000;

    public function up(): void
    {
        if (! Schema::hasTable('perizinan_instrument4_answers')) {
            return;
        }

        DB::table('perizinan_instrument4_answers')
            ->where('question_no', '>=', 889)
            ->update(['question_no' => DB::raw('question_no + '.self::PHASE)]);

        DB::table('perizinan_instrument4_answers')
            ->where('question_no', '>=', 889 + self::PHASE)
            ->update(['question_no' => DB::raw('question_no - '.(self::PHASE - 1))]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('perizinan_instrument4_answers')) {
            return;
        }

        DB::table('perizinan_instrument4_answers')
            ->where('question_no', '>=', 890)
            ->update(['question_no' => DB::raw('question_no + '.self::PHASE)]);

        DB::table('perizinan_instrument4_answers')
            ->where('question_no', '>=', 890 + self::PHASE)
            ->update(['question_no' => DB::raw('question_no - '.(self::PHASE + 1))]);
    }
}
