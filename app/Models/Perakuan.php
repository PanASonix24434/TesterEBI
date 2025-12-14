<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Appeal;
>>>>>>> testerebi/pali_MS04&MS05_2

class Perakuan extends Model
{
    use HasFactory;

<<<<<<< HEAD
    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'perakuans';

=======
>>>>>>> testerebi/pali_MS04&MS05_2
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
<<<<<<< HEAD
        'no_vesel',
=======
>>>>>>> testerebi/pali_MS04&MS05_2
        'negeri_asal_vesel',
        'pelabuhan_pangkalan',
        'pangkalan_asal',
        'pangkalan_baru',
        'justifikasi_pindaan',
        'justifikasi_perolehan',
<<<<<<< HEAD
        'tarikh_mula_kelulusan',
        'tarikh_tamat_kelulusan',
        'alamat_limbungan_luar_negara',
        'negara_limbungan',
=======
        'justifikasi_lanjutan_tempoh',
        'tarikh_mula_kelulusan',
        'tarikh_tamat_kelulusan',
        // New fields for Vesel Bina Baru Luar Negara
        'alamat_limbungan_luar_negara',
        'negara_limbungan',
        // New fields for equipment change
>>>>>>> testerebi/pali_MS04&MS05_2
        'no_permit_peralatan',
        'jenis_peralatan_asal',
        'jenis_peralatan_baru',
        'justifikasi_tukar_peralatan',
<<<<<<< HEAD
=======
        // New fields for company name change
>>>>>>> testerebi/pali_MS04&MS05_2
        'no_pendaftaran_perniagaan',
        'tarikh_pendaftaran_syarikat',
        'tarikh_luput_pendaftaran',
        'status_perniagaan',
        'nama_syarikat_baru',
        'justifikasi_tukar_nama',
<<<<<<< HEAD
        'kelulusan_perolehan_id',
        'selected_permits',
        'status',
        'surat_jual_beli_terpakai_path',
        'lesen_skl_terpakai_path',
        'kertas_kerja_bina_baru_path',
        'kertas_kerja_bina_baru_luar_negara_path',
        'lesen_skl_bina_baru_path',
=======
        'status',
        'surat_jual_beli_terpakai_path',
        'lesen_skl_terpakai_path',
        'dokumen_sokongan_terpakai_path',
        'akuan_sumpah_bina_baru_path',
        'lesen_skl_bina_baru_path',
        'dokumen_sokongan_bina_baru_path',
        'dokumen_sokongan_pangkalan_path',
        'dokumen_sokongan_bahan_binaan_path',
        'dokumen_sokongan_path',
        // New document fields for equipment change
        'dokumen_sokongan_tukar_peralatan_path',
        // New document fields for company name change
>>>>>>> testerebi/pali_MS04&MS05_2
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
<<<<<<< HEAD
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
=======
        // New fields for updated document structure
        'kertas_kerja_bina_baru_path',
        'kertas_kerja_bina_baru_luar_negara_path',
        'dokumen_sokongan_bina_baru_array',
        'dokumen_sokongan_bina_baru_luar_negara_array',
        // Additional dokumen sokongan array fields
        'dokumen_sokongan_terpakai_array',
        'dokumen_sokongan_pangkalan_array',
        'dokumen_sokongan_bahan_binaan_array',
        'dokumen_sokongan_tukar_peralatan_array',
        // New fields for kelulusan perolehan selection
        'kelulusan_perolehan_id',
        'selected_permits',
    ];

    protected $casts = [
        'perakuan' => 'integer',
>>>>>>> testerebi/pali_MS04&MS05_2
    ];

    protected static function boot()
    {
        parent::boot();
<<<<<<< HEAD

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
=======
    
        static::creating(function ($model) {
            $userId = $model->user_id ?? auth()->id();
    
            if (empty($model->appeal_id) || $model->appeal_id == 0 || $model->appeal_id === '0') {
                // Find existing appeal by user
                $latestAppeal = \App\Models\Appeal::where('applicant_id', $userId)
                                                  ->orderByDesc('created_at')
                                                  ->first();
    
                if ($latestAppeal) {
                    $model->appeal_id = $latestAppeal->id;
                } else {
                    // If no appeal exists, create a new one
                    $newAppeal = \App\Models\Appeal::create([
                        'applicant_id' => $userId,
                        'status' => 'draft',
                    ]);
                    $model->appeal_id = $newAppeal->id;
                }
>>>>>>> testerebi/pali_MS04&MS05_2
            }
        });
    }

    public function appeal()
    {
        return $this->belongsTo(Appeal::class, 'appeal_id');
    }

<<<<<<< HEAD
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelulusanPerolehan()
    {
        return $this->belongsTo(\App\Models\KelulusanPerolehan::class, 'kelulusan_perolehan_id');
    }
}

=======
    public function kelulusanPerolehan()
    {
        return $this->belongsTo(KelulusanPerolehan::class);
    }
}
>>>>>>> testerebi/pali_MS04&MS05_2
