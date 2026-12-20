<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanInstrument3 extends Model
{
    protected $table = 'perizinan_instrument3s';

    protected $fillable = [
        'identity_id',

        // III.D PRASARANA PUSKESMAS (Ya=1, Tidak=0)
        'prasarana_q1',
        'prasarana_q2',
        'prasarana_q3',
        'prasarana_q4',
        'prasarana_q5',
        'prasarana_q6',
        'prasarana_q7',
        'prasarana_q8',
        'prasarana_q9',
        'prasarana_q10',
        'prasarana_q11',
        'prasarana_q12',
        'prasarana_q13',
        'prasarana_q14',
        'prasarana_q15',
        'prasarana_q16',
        'prasarana_q17',
        'prasarana_q18',
        'prasarana_q19',
        'prasarana_q20',
        'prasarana_q21',
        'prasarana_q22',
        'prasarana_q23',
        'prasarana_q24',
        'prasarana_q25',
        'prasarana_q26',
        'prasarana_q27',
        'prasarana_q28',
        'prasarana_q29',
        'prasarana_q30',
        'prasarana_q31',
        'prasarana_q32',
        'prasarana_q33',
        'prasarana_q34',
        'prasarana_q35',
        'prasarana_q36',
        'prasarana_q37',
        'prasarana_q38',
        'prasarana_q39',
        'prasarana_q40',
        'prasarana_q41',
        'prasarana_q42',
        'prasarana_q43',
        'prasarana_q44',
        'prasarana_q45',
        'prasarana_q46',
        'prasarana_q47',
        'prasarana_q48',
        'prasarana_q49',
        'prasarana_q50',
        'prasarana_q51',
        'prasarana_q52',
        'prasarana_q53',
        'prasarana_q54',
        'prasarana_q55',
        'prasarana_q56',
        'prasarana_q57',
        'prasarana_q58',
        'prasarana_q59',
        'prasarana_q60',
        'prasarana_q61',
        'prasarana_q62',
        'prasarana_q63',
        'prasarana_q64',
        'prasarana_q65',
        'prasarana_q66',
        'prasarana_q67',

        // Detail non-boolean
        'prasarana_sumber_air_lainnya',
        'prasarana_sumber_air_bersih',
        'prasarana_sumber_listrik_utama',
        'prasarana_sumber_listrik_utama_lainnya',
        'prasarana_kekuatan_daya_pln',
        'prasarana_sumber_listrik_cadangan',
        'prasarana_kekuatan_daya_cadangan',

        'prasarana_mobil_jenazah_jumlah',
        'prasarana_roda2_jumlah',

        // Rekap dan skor
        'prasarana_total_ya',
        'prasarana_total_terisi',
        'prasarana_persentase',
        'prasarana_skor',
    ];

    public function identity()
    {
        return $this->belongsTo(\App\Dinkes\PerizinanIdentity::class, 'identity_id', 'id');
    }
}

