<?php

namespace App\Models\TukarZon;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemohonProfile extends Model
{
    use HasFactory;

    protected $table = 'tz_pemohon_profiles';

    protected $fillable = [
        'user_id',
        'pengurus_nama',
        'pemohon_nama',
        'pemohon_nokp',
        'pemohon_umur',
        'pemohon_jantina',
        'pemohon_agama',
        'pemohon_bangsa',
        'pemohon_status_perkahwinan',
        'pemohon_status_oku',
        'pemohon_status_bumiputera',
        'pemohon_telefon',
        'pemohon_telefon_kedua',
        'pemohon_telefon_pejabat',
        'pemohon_emel',
        'pemohon_alamat',
        'pemohon_alamat_kediaman',
        'pemohon_poskod_kediaman',
        'pemohon_daerah_kediaman',
        'pemohon_negeri_kediaman',
        'pemohon_parlimen',
        'pemohon_kerusi_parlimen',
        'pemohon_alamat_surat',
        'pemohon_poskod_surat',
        'pemohon_daerah_surat',
        'pemohon_negeri_surat',
        'no_siri_ssd_lesen',
    ];

    protected $casts = [
        'pemohon_status_oku' => 'boolean',
        'pemohon_status_bumiputera' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

