<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanInstrument2 extends Model
{
    protected $table = 'perizinan_instrument2s';

    protected $fillable = [
        'identity_id',
        // III.C BANGUNAN PUSKESMAS (Ya=1, Tidak=0)
        'bangunan_q1',
        'bangunan_q2',
        'bangunan_q3',
        'bangunan_q4',
        'bangunan_q5',
        'bangunan_q6',
        'bangunan_q7',
        'bangunan_q8',
        'bangunan_q9',
        'bangunan_q10',
        'bangunan_q11',
        'bangunan_q12',
        'bangunan_q13',
        'bangunan_q14',
        'bangunan_q15',
        'bangunan_q16',
        'bangunan_q17',
        'bangunan_q18',
        'bangunan_q19',
        'bangunan_q20',
        'bangunan_q21',
        'bangunan_q22',
        'bangunan_q23',
        'bangunan_q24',
        'bangunan_q25',
        'bangunan_q26',
        'bangunan_q27',
        'bangunan_q28',
        'bangunan_q29',
        'bangunan_q30',
        'bangunan_q31',
        'bangunan_q32',
        'bangunan_q33',
        'bangunan_q34',
        'bangunan_q35',
        'bangunan_q36',
        'bangunan_q37',
        'bangunan_q38',
        'bangunan_q39',
        'bangunan_q40',
        'bangunan_q40_a',
        'bangunan_q40_b',
        'bangunan_q40_c',
        'bangunan_q40_d',
        'bangunan_q40_e',
        'bangunan_q41',
        'bangunan_q41_a',
        'bangunan_q41_b1',
        'bangunan_q41_b2',
        'bangunan_q41_c1',
        'bangunan_q41_c2',
        'bangunan_q41_d',
        'bangunan_q41_e',
        'bangunan_q41_f',
        'bangunan_q41_g',
        'bangunan_q41_h',
        'bangunan_q41_i',
        'bangunan_q41_j',
        'bangunan_q41_k',
        'bangunan_q41_l',
        'bangunan_q41_m1',
        'bangunan_q41_m2',
        'bangunan_q41_n',
        'bangunan_q41_o',
        'bangunan_q41_p',
        'bangunan_q41_q',
        'bangunan_q42',
        'bangunan_q42_a',
        'bangunan_q42_b',
        'bangunan_q42_c',
        'bangunan_q42_d',
        'bangunan_q42_e',
        'bangunan_q42_f',
        'bangunan_q42_g',
        'bangunan_q42_h',
        'bangunan_q42_i',
        'bangunan_q42_j',
        'bangunan_q42_k',
        // Rekap
        'bangunan_total_ya',
        'bangunan_total_terisi',
        'bangunan_persentase',
        'bangunan_skor',
    ];

    public function identity()
    {
        return $this->belongsTo(\App\Dinkes\PerizinanIdentity::class, 'identity_id', 'id');
    }
}

