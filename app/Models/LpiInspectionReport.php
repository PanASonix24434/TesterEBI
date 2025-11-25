<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LpiInspectionReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'inspector_id',

        // Maklumat Pemilik
        'no_pendaftaran_vesel',
        'pangkalan',
        'nama_pemilik_vesel',
        'no_kp_pendaftaran_syarikat',

        // Maklumat Vesel - Page 1
        'jenis_vesel',
        'bahan_pembinaan',
        'warna_utama',
        'warna_tambahan',
        'panjang_keseluruhan',
        'lebar_keseluruhan',
        'tinggi_keseluruhan',
        'draf_maksimum',
        'jenis_haluan',
        'jenis_buritan',
        'tonnage_kasar',
        'tonnage_bersih',

        // Maklumat Vesel - Page 2
        'bilangan_sekat',
        'jenis_dek',
        'bahan_dek',
        'jenis_geladak',
        'bahan_geladak',
        'bilangan_tiang',
        'ketinggian_tiang',
        'jenis_kemudi',
        'kedudukan_kemudi',
        'jenis_rumah_kemudi',
        'bahan_rumah_kemudi',

        // Maklumat Vesel - Page 3
        'bilangan_palka',
        'jenis_palka',
        'sistem_penyejukan',
        'kapasiti_palka',
        'bilangan_tangki_air',
        'kapasiti_tangki_air',
        'bilangan_tangki_minyak',
        'kapasiti_tangki_minyak',
        'sistem_bekalan_air',
        'sistem_pembuangan',

        // Maklumat Vesel - Page 4
        'bilangan_anak_kapal',
        'kemudahan_tidur',
        'kemudahan_masak',
        'kemudahan_mandi',
        'kemudahan_tandas',
        'peralatan_dapur',
        'lain_lain_kemudahan',

        // Maklumat Enjin
        'bilangan_enjin',
        'jenis_enjin',
        'jenama_enjin',
        'model_enjin',
        'no_siri_enjin',
        'kuasa_enjin',
        'bahan_api',
        'sistem_penyejukan_enjin',
        'sistem_pelinciran',
        'sistem_elektrik',
        'propeller_jenis',
        'propeller_bilangan_bilah',
        'propeller_diameter',

        // Peralatan Pelayaran
        'kompas_magnetik',
        'kompas_gyro',
        'gps',
        'radar',
        'depth_sounder',
        'autopilot',
        'radio_vhf',
        'radio_hf',
        'radio_mf',
        'epirb',
        'ais',
        'peralatan_pelayaran_lain',

        // Peralatan Keselamatan
        'life_jacket',
        'life_jacket_quantity',
        'life_buoy',
        'life_buoy_quantity',
        'life_raft',
        'life_raft_quantity',
        'fire_extinguisher',
        'fire_extinguisher_quantity',
        'flare',
        'flare_quantity',
        'first_aid_kit',
        'emergency_light',
        'peralatan_keselamatan_lain',

        // Kelengkapan Menangkap Ikan
        'pukat_tunda',
        'pukat_jerut',
        'jaring_insang',
        'rawai',
        'pancing',
        'bubu',
        'pukat_tarik',
        'kelengkapan_lain',
        'spesifikasi_alat',

        // Butiran Pemeriksaan
        'keadaan_vesel',
        'ketulinan_vesel',
        'jenis_kulit',
        'catatan_pemeriksaan',
        'syor_pemeriksaan',
        'status_lpi',
        'sebab_tidak_lulus',

        // Upload files
        'borang_kehadiran_path',
        'inspection_photos',

        // Timestamps and status
        'inspection_date',
        'completed_at',
        'submitted_to_kdp_at',
        'kdp_status',
        'kdp_comments',
        'kdp_reviewer_id',
        'kdp_reviewed_at'
    ];

    protected $casts = [
        'inspection_photos' => 'array',
        'inspection_date' => 'datetime',
        'completed_at' => 'datetime',
        'submitted_to_kdp_at' => 'datetime',
        'kdp_reviewed_at' => 'datetime',

        // Boolean casts for equipment
        'kompas_magnetik' => 'boolean',
        'kompas_gyro' => 'boolean',
        'gps' => 'boolean',
        'radar' => 'boolean',
        'depth_sounder' => 'boolean',
        'autopilot' => 'boolean',
        'radio_vhf' => 'boolean',
        'radio_hf' => 'boolean',
        'radio_mf' => 'boolean',
        'epirb' => 'boolean',
        'ais' => 'boolean',
        'life_jacket' => 'boolean',
        'life_buoy' => 'boolean',
        'life_raft' => 'boolean',
        'fire_extinguisher' => 'boolean',
        'flare' => 'boolean',
        'first_aid_kit' => 'boolean',
        'emergency_light' => 'boolean',
        'pukat_tunda' => 'boolean',
        'pukat_jerut' => 'boolean',
        'jaring_insang' => 'boolean',
        'rawai' => 'boolean',
        'pancing' => 'boolean',
        'bubu' => 'boolean',
        'pukat_tarik' => 'boolean'
    ];

    // Relationships
    public function application()
    {
        return $this->belongsTo(PermohonanPerolehanVeselSklTerpakai::class, 'application_id');
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function kdpReviewer()
    {
        return $this->belongsTo(User::class, 'kdp_reviewer_id');
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('completed_at');
    }

    public function scopePendingKdpReview($query)
    {
        return $query->whereNotNull('submitted_to_kdp_at')
                    ->whereNull('kdp_reviewed_at');
    }

    public function scopeApprovedByKdp($query)
    {
        return $query->where('kdp_status', 'approved');
    }

    // Helper methods
    public function isCompleted()
    {
        return !is_null($this->completed_at);
    }

    public function isSubmittedToKdp()
    {
        return !is_null($this->submitted_to_kdp_at);
    }

    public function isReviewedByKdp()
    {
        return !is_null($this->kdp_reviewed_at);
    }

    public function getStatusAttribute()
    {
        if ($this->isReviewedByKdp()) {
            return $this->kdp_status;
        }

        if ($this->isSubmittedToKdp()) {
            return 'pending_kdp_review';
        }

        if ($this->isCompleted()) {
            return 'completed';
        }

        return 'in_progress';
    }
}
