<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanProvValidation extends Model
{
    protected $table = 'perizinan_prov_validations';

    protected $fillable = [
        'identity_id',
        'instrumen_no',
        'validation_answers',
        'total_ya',
        'total_terisi',
        'percentage',
        'validated_by',
    ];

    protected $casts = [
        'validation_answers' => 'array',
    ];

    public function identity()
    {
        return $this->belongsTo(\App\Dinkes\PerizinanIdentity::class, 'identity_id', 'id');
    }

    public function validator()
    {
        return $this->belongsTo(\App\Admin::class, 'validated_by', 'id');
    }
}
