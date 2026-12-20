<?php

/**
 * Fixture IDs untuk Laravel Dusk — sesuaikan jika data DB berubah.
 * Jalankan: php storage/dusk_discover_fixtures.php
 */
return [

    'app_url' => env('DUSK_APP_URL', env('APP_URL', 'http://sistem.rekomendasi.test')),

    /**
     * Wajibkan database terpisah saat menjalankan Dusk (best practice).
     * Set true hanya untuk debugging darurat — data dev bisa tercemar.
     */
    'allow_shared_database' => (bool) env('DUSK_ALLOW_SHARED_DB', false),

    /** Substring yang harus ada di DB_DATABASE saat Dusk (mis. epkp_dusk). */
    'required_database_suffix' => env('DUSK_REQUIRED_DB_SUFFIX', '_dusk'),

    'superadmin_id' => (int) env('DUSK_SUPERADMIN_ID', 2),

    'puskesmas_admin_id' => (int) env('DUSK_PUSKESMAS_ADMIN_ID', 33),

    /** Assessment dengan indikator gagal (PKMBLANAKAN Tw4 2026) — TC.NAV.001/002 */
    'assessment_with_report_id' => (int) env('DUSK_ASSESSMENT_REPORT_ID', 5633),

    /** PUSKESMAS_TEST — tanpa indikator gagal di report — TC.NAV.003 */
    'assessment_empty_report_id' => (int) env('DUSK_ASSESSMENT_EMPTY_ID', 5627),

    /** Assessment milik akun Puskesmas — TC.NAV.004 */
    'puskesmas_assessment_id' => (int) env('DUSK_PUSKESMAS_ASSESSMENT_ID', 4520),

    /** Triwulan 2 dengan target proporsional + indikator gagal — TC.RPT.003 (ID 2268, PKMKAWALU 2025) */
    'assessment_tw2_proportional_id' => (int) env('DUSK_ASSESSMENT_TW2_ID', 2268),

    /** ID tidak ada di DB — TC.RPT.004 */
    'assessment_not_found_id' => (int) env('DUSK_ASSESSMENT_NOT_FOUND_ID', 999999),

    /** Baris performance dengan KB + kartu AI — TC.AI.001–004 (performance-666904) */
    'ai_row_id' => env('DUSK_AI_ROW_ID', 'performance-666904'),

    /** Baris alternatif untuk uji ulang Muat Saran — TC.AI.004 */
    'ai_row_id_reload' => env('DUSK_AI_ROW_ID_RELOAD', 'performance-669027'),

    /** Baris untuk simulasi timeout UI — TC.AI.005 */
    'ai_row_id_timeout' => env('DUSK_AI_ROW_ID_TIMEOUT', 'performance-693498'),

    /** Baris management Klaster 1 skor 7 / urgensi RENDAH — TC.MGMT.AI.001, 002c, 003 */
    'mgmt_ai_row_id' => env('DUSK_MGMT_AI_ROW_ID', 'management-393952'),

    /** Skor 0 → urgensi TINGGI (rule-based) — TC.MGMT.AI.002a */
    'mgmt_ai_row_id_tinggi' => env('DUSK_MGMT_AI_ROW_TINGGI', 'management-393987'),

    /** Skor 4 → urgensi SEDANG (rule-based) — TC.MGMT.AI.002b */
    'mgmt_ai_row_id_sedang' => env('DUSK_MGMT_AI_ROW_SEDANG', 'management-393990'),

    /** Baris alternatif muat ulang — TC.MGMT.AI.004 */
    'mgmt_ai_row_id_reload' => env('DUSK_MGMT_AI_ROW_RELOAD', 'management-393964'),

    /** Baris utama untuk uji simpan — TC.SAVE.001/004 */
    'save_row_id' => env('DUSK_SAVE_ROW_ID', 'performance-666904'),

    /** Input Penilaian — dokumen PDF ada di storage — TC.DOC.001 */
    'doc_pdf_part_id' => (int) env('DUSK_DOC_PDF_PART_ID', 22262),
    'doc_pdf_performance_id' => (int) env('DUSK_DOC_PDF_PERFORMANCE_ID', 797283),
    'doc_pdf_indicator_id' => (int) env('DUSK_DOC_PDF_INDICATOR_ID', 98),

    /** Input Penilaian — dokumen gambar JPG — TC.DOC.002 */
    'doc_image_part_id' => (int) env('DUSK_DOC_IMAGE_PART_ID', 22514),
    'doc_image_performance_id' => (int) env('DUSK_DOC_IMAGE_PERFORMANCE_ID', 797299),
    'doc_image_indicator_id' => (int) env('DUSK_DOC_IMAGE_INDICATOR_ID', 184),

    /** Path DB ada, file storage hilang — TC.DOC.005 */
    'doc_missing_part_id' => (int) env('DUSK_DOC_MISSING_PART_ID', 21821),
    'doc_missing_performance_id' => (int) env('DUSK_DOC_MISSING_PERFORMANCE_ID', 797266),
    'doc_missing_indicator_id' => (int) env('DUSK_DOC_MISSING_INDICATOR_ID', 80),

    /** Upload Puskesmas — assessment OPEN — TC.DOC.003/004 */
    'doc_upload_part_id' => (int) env('DUSK_DOC_UPLOAD_PART_ID', 18061),
    'doc_upload_indicator_id' => (int) env('DUSK_DOC_UPLOAD_INDICATOR_ID', 52),
    'doc_upload_sa_id' => (int) env('DUSK_DOC_UPLOAD_SA_ID', 9039),

];
