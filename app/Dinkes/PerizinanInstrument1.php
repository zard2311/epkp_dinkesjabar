<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanInstrument1 extends Model
{
    protected $table = 'perizinan_instrument1s';

    protected $fillable = [
        'identity_id',
        'nomor_sertifikat_standar',
        'tanggal_terbit_sertifikat_standar',
        'kategori_wilayah',
        'kategori_pelayanan',
        'lokasi_q1',
        'lokasi_q2',
        'lokasi_q3',
        'lokasi_q4',
        'lokasi_q5',
        'lokasi_q6',
        'lokasi_q7',
        'lokasi_q8',
        'lokasi_q9',
        'lokasi_q10',
        'lokasi_q11',
        'lokasi_q12',
        'lokasi_q13',
        'lokasi_q14',
        'lokasi_q15',
        'lokasi_q16',
        'lokasi_total',
    ];

    public function identity()
    {
        return $this->belongsTo(\App\Dinkes\PerizinanIdentity::class, 'identity_id', 'id');
    }
}

