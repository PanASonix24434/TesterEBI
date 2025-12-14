<?php

namespace App\Models\PP_PPV_08_A;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PP_PPV_08_A\aktiviti_slp_04a;
use App\Models\PP_PPV_08_A\laporan_lpi_04a;
use App\Models\PP_PPV_08_A\permohonan_04a;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class kelulusan_04a extends Model
{
    use SoftDeletes;
    protected $table = 'kelulusan_04a';

    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'id',
        'uuid',
        // step 1
        'perlu_SLP',
        'cadang tarikh periksa',
        'Tempat Pemeriksaan',
        'pilih tarikh',
        'nama pemeriksa satu',
        'nama pemeriksa dua',

        'semakan_lesen',
        'sokongan_lesen',
        'ulasan_lesen',

        // Audit & status tracking
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'read_by',
    ];

    public function permohonan()
    {
        return $this->belongsTo(permohonan_04a::class, 'uuid', 'uuid');
    }

    public function aktivitiSLP()
    {
        return $this->hasMany(aktiviti_slp_04a::class, 'kelulusan_uuid', 'uuid');
    }

    public function laporanLPI()
    {
        return $this->hasOne(laporan_lpi_04a::class, 'kelulusan_uuid', 'uuid');
    }

}
