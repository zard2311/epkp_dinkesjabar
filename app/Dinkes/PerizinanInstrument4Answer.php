<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanInstrument4Answer extends Model
{
    protected $table = 'perizinan_instrument4_answers';

    protected $fillable = [
        'identity_id',
        'question_no',
        'value',
    ];
}

