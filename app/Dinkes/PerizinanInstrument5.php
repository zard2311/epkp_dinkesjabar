<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanInstrument5 extends Model
{
    protected $table = 'perizinan_instrument5s';

    protected $fillable = [
        'identity_id',
        'obat_ketersediaan',
        'obat_skor',
    ];

    public function identity()
    {
        return $this->belongsTo(\App\Dinkes\PerizinanIdentity::class, 'identity_id', 'id');
    }
}

