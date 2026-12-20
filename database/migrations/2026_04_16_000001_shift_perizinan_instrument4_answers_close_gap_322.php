<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Form Instrumen 4: blok Q berakhir di peralatan_q321, blok R memakai offset +322 sehingga baris pertama R = q323 — q322 tidak pernah ada di HTML.
 * Offset R..AN digeser −1; jawaban tersimpan untuk q323–q859 dipetakan ke q322–q858.
 */
class ShiftPerizinanInstrument4AnswersCloseGap322 extends Migration
{
    private const PHASE = 20000;

    public function up(): void
    {
        if (! Schema::hasTable('perizinan_instrument4_answers')) {
            return;
        }

        // q322 tidak pernah ada di HTML; jika ada data lama di q322, hapus agar tidak bentrok saat shift 323→322.
        DB::table('perizinan_instrument4_answers')
            ->where('question_no', 322)
            ->delete();

        // Jika fase-1 belum berjalan, lakukan (323–859) → (323+PHASE – 859+PHASE)
        $hasPhase1 = DB::table('perizinan_instrument4_answers')
            ->whereBetween('question_no', [323 + self::PHASE, 859 + self::PHASE])
            ->exists();
        if (! $hasPhase1) {
            DB::table('perizinan_instrument4_answers')
                ->whereBetween('question_no', [323, 859])
                ->update(['question_no' => DB::raw('question_no + '.self::PHASE)]);
        }

        DB::table('perizinan_instrument4_answers')
            ->whereBetween('question_no', [323 + self::PHASE, 859 + self::PHASE])
            ->update(['question_no' => DB::raw('question_no - '.(self::PHASE + 1))]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('perizinan_instrument4_answers')) {
            return;
        }

        DB::table('perizinan_instrument4_answers')
            ->whereBetween('question_no', [322, 858])
            ->update(['question_no' => DB::raw('question_no + '.self::PHASE)]);

        DB::table('perizinan_instrument4_answers')
            ->whereBetween('question_no', [322 + self::PHASE, 858 + self::PHASE])
            ->update(['question_no' => DB::raw('question_no - '.(self::PHASE - 1))]);
    }
}
