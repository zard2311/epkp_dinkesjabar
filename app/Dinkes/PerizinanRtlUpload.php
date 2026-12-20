<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class PerizinanRtlUpload extends Model
{
    protected $table = 'perizinan_rtl_uploads';

    protected $fillable = [
        'identity_id',
        'rtl_index',
        'type',
        'file_path',
        'original_filename',
        'description',
        'is_accepted',
    ];

    protected $casts = [
        'is_accepted' => 'boolean',
    ];

    public function identity()
    {
        return $this->belongsTo('App\Dinkes\PerizinanIdentity', 'identity_id');
    }
}
