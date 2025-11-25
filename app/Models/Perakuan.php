<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Perakuan extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'perakuans';

    protected $fillable = [
        'user_id',
        'appeal_id',
        'perakuan',
        'type',
        'jenis_pindaan_syarat',
        'jenis_bahan_binaan_vesel',
        'nyatakan',
        'jenis_perolehan',
        'negeri_limbungan_baru',
        'nama_limbungan_baru',
        'daerah_baru',
        'alamat_baru',
        'poskod_baru',
        'pernah_berdaftar',
        'no_pendaftaran_vesel',
        'no_vesel',
        'negeri_asal_vesel',
        'pelabuhan_pangkalan',
        'pangkalan_asal',
        'pangkalan_baru',
        'justifikasi_pindaan',
        'justifikasi_perolehan',
        'tarikh_mula_kelulusan',
        'tarikh_tamat_kelulusan',
        'alamat_limbungan_luar_negara',
        'negara_limbungan',
        'no_permit_peralatan',
        'jenis_peralatan_asal',
        'jenis_peralatan_baru',
        'justifikasi_tukar_peralatan',
        'no_pendaftaran_perniagaan',
        'tarikh_pendaftaran_syarikat',
        'tarikh_luput_pendaftaran',
        'status_perniagaan',
        'nama_syarikat_baru',
        'justifikasi_tukar_nama',
        'kelulusan_perolehan_id',
        'selected_permits',
        'status',
        'surat_jual_beli_terpakai_path',
        'lesen_skl_terpakai_path',
        'kertas_kerja_bina_baru_path',
        'kertas_kerja_bina_baru_luar_negara_path',
        'lesen_skl_bina_baru_path',
        'borang_e_kaedah_13_path',
        'profil_perniagaan_enterprise_path',
        'form_9_path',
        'form_24_path',
        'form_44_path',
        'form_49_path',
        'pendaftaran_persatuan_path',
        'profil_persatuan_path',
        'pendaftaran_koperasi_path',
        'profil_koperasi_path',
        'kcl_comments',
        'ppl_comments',
        'pk_comments',
        'perakuan_checkbox',
    ];

    protected $casts = [
        'tarikh_mula_kelulusan' => 'date',
        'tarikh_tamat_kelulusan' => 'date',
        'tarikh_pendaftaran_syarikat' => 'date',
        'tarikh_luput_pendaftaran' => 'date',
        'perakuan' => 'boolean',
        'perakuan_checkbox' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function appeal()
    {
        return $this->belongsTo(Appeal::class, 'appeal_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelulusanPerolehan()
    {
        return $this->belongsTo(\App\Models\KelulusanPerolehan::class, 'kelulusan_perolehan_id');
    }
}

