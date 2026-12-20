<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PerizinanIdentity extends Model
{
    /** @var bool|null */
    private static $hasReuploadDocNumsColumn;

    /** @var bool|null */
    private static $hasProvSuratStatusColumn;

    protected $casts = [
        'kabkota_kel_reviewed_at' => 'datetime',
        'kabkota_surat_permohonan_at' => 'datetime',
        'kabkota_surat_prov_reviewed_at' => 'datetime',
        'kabkota_surat_prov_notif_ack_at' => 'datetime',
        'prov_validation_data' => 'array',

        'kabkota_kel_doc_checklist' => 'array',
        'kabkota_kel_last_reupload_doc_nums' => 'array',
    ];

    protected $fillable = [
        'admin_id',
        'year',
        'nama_pengisi',
        'no_hp_pengisi',
        'tanggal_pengisian',
        'nama_puskesmas',
        'nomor_registrasi',
        'tanggal_pendirian',
        'alamat',
        'kecamatan',
        'kabupaten_kota',
        'provinsi',
        'telepon_puskesmas',
        'email',
        'website',
        'is_terakreditasi',
        'tanggal_akreditasi',
        'tanggal_berakhir_akreditasi',
        'strata_akreditasi',
        'kabkota_kel_status',
        'kabkota_kel_catatan',
        'kabkota_kel_reviewed_at',
        'kabkota_kel_reviewed_by',
        'kabkota_surat_permohonan_path',
        'kabkota_surat_permohonan_at',
        'kabkota_surat_prov_status',
        'kabkota_surat_prov_reviewed_at',
        'kabkota_surat_prov_reviewed_by',
        'kabkota_surat_prov_notif_ack_at',

        'prov_validation_data',
        'kabkota_kel_doc_checklist',
        'kabkota_kel_last_reupload_doc_nums',
    ];

    public function admin()
    {
        return $this->belongsTo(\App\Admins::class, 'admin_id', 'id');
    }

    public function kelengkapanDocument()
    {
        return $this->hasOne(PerizinanKelengkapanDocument::class, 'identity_id', 'id');
    }

    public static function hasReuploadDocNumsColumn(): bool
    {
        if (self::$hasReuploadDocNumsColumn === null) {
            try {
                self::$hasReuploadDocNumsColumn = Schema::hasColumn(
                    'perizinan_identities',
                    'kabkota_kel_last_reupload_doc_nums'
                );
            } catch (\Throwable $e) {
                self::$hasReuploadDocNumsColumn = false;
            }
        }

        return self::$hasReuploadDocNumsColumn;
    }

    public static function hasProvSuratStatusColumn(): bool
    {
        if (self::$hasProvSuratStatusColumn === null) {
            try {
                self::$hasProvSuratStatusColumn = Schema::hasColumn(
                    'perizinan_identities',
                    'kabkota_surat_prov_status'
                );
            } catch (\Throwable $e) {
                self::$hasProvSuratStatusColumn = false;
            }
        }

        return self::$hasProvSuratStatusColumn;
    }

    /** @return string|null menunggu|disetujui */
    public function suratProvStatusEffective(): ?string
    {
        if (empty($this->kabkota_surat_permohonan_path)) {
            return null;
        }
        if (! self::hasProvSuratStatusColumn()) {
            return null;
        }
        $st = $this->kabkota_surat_prov_status;
        if ($st === 'menunggu' || $st === 'disetujui') {
            return $st;
        }

        return 'menunggu';
    }

    public function suratProvMenungguKabNotifikasi(): bool
    {
        return $this->suratProvStatusEffective() === 'disetujui'
            && $this->kabkota_surat_prov_notif_ack_at === null;
    }

    public function getAttribute($key)
    {
        if ($key === 'kabkota_kel_last_reupload_doc_nums' && ! self::hasReuploadDocNumsColumn()) {
            return null;
        }
        if (in_array($key, [
            'kabkota_surat_prov_status',
            'kabkota_surat_prov_reviewed_at',
            'kabkota_surat_prov_reviewed_by',
            'kabkota_surat_prov_notif_ack_at',
        ], true) && ! self::hasProvSuratStatusColumn()) {
            return null;
        }

        return parent::getAttribute($key);
    }

    public function setAttribute($key, $value)
    {
        if ($key === 'kabkota_kel_last_reupload_doc_nums' && ! self::hasReuploadDocNumsColumn()) {
            return $this;
        }
        if (in_array($key, [
            'kabkota_surat_prov_status',
            'kabkota_surat_prov_reviewed_at',
            'kabkota_surat_prov_reviewed_by',
            'kabkota_surat_prov_notif_ack_at',
        ], true) && ! self::hasProvSuratStatusColumn()) {
            return $this;
        }

        return parent::setAttribute($key, $value);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function (self $model) {
            if (! self::hasReuploadDocNumsColumn()) {
                unset($model->attributes['kabkota_kel_last_reupload_doc_nums']);
            }
            if (! self::hasProvSuratStatusColumn()) {
                foreach ([
                    'kabkota_surat_prov_status',
                    'kabkota_surat_prov_reviewed_at',
                    'kabkota_surat_prov_reviewed_by',
                    'kabkota_surat_prov_notif_ack_at',
                ] as $col) {
                    unset($model->attributes[$col]);
                }
            }
        });
    }

    public function provValidations()
    {
        return $this->hasMany(PerizinanProvValidation::class, 'identity_id', 'id');
    }
}

