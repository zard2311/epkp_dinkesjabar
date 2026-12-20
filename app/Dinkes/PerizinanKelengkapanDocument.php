<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanKelengkapanDocument extends Model
{
    protected $table = 'perizinan_kelengkapan_documents';

    protected $fillable = [
        'identity_id',
        'dokumen_sertifikat_tanah',
        'dokumen_kajian_kelayakan',
        'dokumen_pengelolaan_lingkungan',
        'dokumen_sk_bupati',
        'dokumen_profil_puskesmas',
        'dokumen_penilaian_kinerja',
        'original_filenames',
    ];

    protected $casts = [
        'original_filenames' => 'array',
    ];

    public function identity()
    {
        return $this->belongsTo(PerizinanIdentity::class, 'identity_id', 'id');
    }
}
