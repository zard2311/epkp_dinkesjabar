<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanInstrument6 extends Model
{
    protected $table = 'perizinan_instrument6s';

    protected $fillable = [
        'identity_id',
        'sdm_kepala_jenis',
        'sdm_kepala_lainnya',
        'sdm_pelatihan_manajemen',
        'sdm_update_aplikasi',
        'sdm_tenaga_matrix',
        'sdm_total_ya',
        'sdm_total_terisi',
        'sdm_persentase',
        'sdm_skor',
    ];

    protected $casts = [
        'sdm_tenaga_matrix' => 'array',
    ];

    public function identity()
    {
        return $this->belongsTo(\App\Dinkes\PerizinanIdentity::class, 'identity_id', 'id');
    }
}
