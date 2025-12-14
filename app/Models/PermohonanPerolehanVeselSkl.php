<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use App\Models\User;

class PermohonanPerolehanVeselSkl extends Model
{
    use HasFactory;

    protected $table = 'permohonan_perolehan_vesel_skl';

    protected $fillable = [
        'application_id',
        'no_rujukan',
        'jenis_pemilikan',
        'status',
        'user_id',
        'skl_id', // SKL license ID for linking applications to SKL

        // Common fields
        'poskod',
        'daerah',
        'negeri',
        'status_bumiputera',
        
        // Individu fields
        'nama_pemilik_individu',
        'no_kad_pengenalan',
        'alamat_1',
        'alamat_2',
        'umur',
        'jantina',
        'telefon_bimbit',
        'telefon_pejabat',
        'bangsa',
        'agama',
        'alamat_emel_individu',
        
        // Syarikat fields
        'nama_pemilik_vesel_syarikat',
        'kategori_pemilikan',
        'alamat_semasa_syarikat',
        'no_telefon_bimbit_syarikat',
        'no_telefon_pejabat_syarikat',
        'poskod_syarikat',
        'no_faks_syarikat',
        'alamat_emel_pejabat_syarikat',
        'daerah_syarikat',
        'negeri_syarikat',
        'status_bumiputera_syarikat',
        
        // Sijil Pendaftaran
        'no_pendaftaran_perniagaan_syarikat',
        'tarikh_pendaftaran_syarikat',
        'tarikh_luput_pendaftaran',
        'status_perniagaan_semasa',
        
        // JSON fields
        'pemegang_saham',
        'pengarah_syarikat',
        'pemunya_benefisial',
        'nama_bank',
        'penyata_untung_rugi',
        
        // Butiran Kewangan
        'aset_syarikat',
        'bulan_1', 'penyata_akaun_1',
        'bulan_2', 'penyata_akaun_2',
        'bulan_3', 'penyata_akaun_3',
        'rekod_transaksi_bulanan',
        
        // Review fields
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        
        // KDP workflow fields
        'kdp_reviewed_by',
        'kdp_reviewed_at',
        'kdp_status',
        'kdp_notes',
        
        // PPW workflow fields
        'ppw_reviewed_by',
        'ppw_reviewed_at',
        'ppw_status',
        'ppw_notes',
        
        // KCSPT workflow fields
        'kcspt_reviewed_by',
        'kcspt_reviewed_at',
        'kcspt_status',
        'kcspt_notes',
        
        // PPN/JPLS workflow fields
        'ppn_jpls_reviewed_by',
        'ppn_jpls_reviewed_at',
        'ppn_jpls_status',
        'ppn_jpls_notes',
        
        // PPL workflow fields
        'ppl_reviewed_by',
        'ppl_reviewed_at',
        'ppl_status',
        'ppl_notes',
        'ppl_meeting_required',
        'ppl_meeting_file',
        'ppl_meeting_ref_no',
        'ppl_meeting_date',
        'ppl_meeting_completed_at',
        
        // KCL workflow fields
        'kcl_reviewed_by',
        'kcl_reviewed_at',
        'kcl_status',
        'kcl_notes',
        
        // PK/SPT workflow fields
        'pk_spt_reviewed_by',
        'pk_spt_reviewed_at',
        'pk_spt_status',
        'pk_spt_notes',
        'kpp_file',
        'kpp_ref_no',
        'spt_number',
        'spt_generated_at',
        'surat_keputusan_number',
        'surat_keputusan_generated_at',

        // Letter generation fields
        'letter_generated_at',
        'letter_generated_by',
        
        // Appeal fields
        'appeal_status',
        'appeal_submitted_at',
        'appeal_justification',
        'appeal_documents',
        'appeal_notes',
        'pk_spt_appeal_original_status',
        'pk_spt_appeal_original_notes',
        
        // Overall completion fields
        'overall_status',
        'completed_at',
        
        // Vessel application fields (step 2)
        'nama_limbungan',
        'daerah_limbungan',
        'negeri_limbungan',
        'alamat_limbungan',
        'poskod_limbungan',
        
        // Butiran Projek & Vesel fields
        'no_lesen_skl',
        'anggaran_kos_projek',
        'punca_kewangan',
        
        // Vesel Bina Baru fields
        'jenis_vesel',
        'jenis_kulit',
        'panjang_vesel',
        'lebar_vesel',
        'dalam_vesel',
        'muatan_vesel',

        // Maklumat Enjin fields
        'jenama_enjin',
        'jenis_enjin',
        'model_enjin',
        'no_siri_enjin',
        'no_enjin',
        'kuasa_enjin',
        'kuasa_kuda',
        'tahun_dibuat_enjin',
        
        // Document fields (step 3)
        'dokumen_surat_pengesahan_pembinaan',
        'dokumen_lesen_pendudukan_sementara',
        'dokumen_lesen_skl',
        
        // Declaration field (step 4)
        'perakuan_agreement',
    ];

    protected $casts = [
        'pemegang_saham' => 'array',
        'pengarah_syarikat' => 'array',
        'pemunya_benefisial' => 'array',
        'nama_bank' => 'array',
        'penyata_untung_rugi' => 'array',
        'aset_syarikat' => 'decimal:2',
        'penyata_akaun_1' => 'decimal:2',
        'penyata_akaun_2' => 'decimal:2',
        'penyata_akaun_3' => 'decimal:2',
        'tarikh_pendaftaran_syarikat' => 'date',
        'tarikh_luput_pendaftaran' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'kdp_reviewed_at' => 'datetime',
        'ppw_reviewed_at' => 'datetime',
        'kcspt_reviewed_at' => 'datetime',
        'ppn_jpls_reviewed_at' => 'datetime',
        'ppl_reviewed_at' => 'datetime',
        'ppl_meeting_date' => 'date',
        'ppl_meeting_completed_at' => 'datetime',
        'kcl_reviewed_at' => 'datetime',
        'pk_spt_reviewed_at' => 'datetime',
        'spt_generated_at' => 'datetime',
        'surat_keputusan_generated_at' => 'datetime',
        'letter_generated_at' => 'datetime',
        'appeal_submitted_at' => 'datetime',
        'completed_at' => 'datetime',
        'application_id' => 'string',
        'user_id' => 'string',
        'reviewed_by' => 'string',
        'kdp_reviewed_by' => 'string',
        'ppw_reviewed_by' => 'string',
        'kcspt_reviewed_by' => 'string',
        'ppn_jpls_reviewed_by' => 'string',
        'ppl_reviewed_by' => 'string',
        'kcl_reviewed_by' => 'string',
        'pk_spt_reviewed_by' => 'string',
        'letter_generated_by' => 'string',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->application_id) {
                $model->application_id = Str::uuid();
            }

            if (!$model->no_rujukan) {
                $model->no_rujukan = $model->generateNoRujukan();
            }
        });
    }

    private function generateNoRujukan()
    {
        $year = date('Y');
        $month = date('m');
        $yearMonth = sprintf('%02d-%02d', $year % 100, $month);

        // Get the highest sequence number for this year-month prefix
        $latestNoRujukan = static::whereNotNull('no_rujukan')
            ->where('no_rujukan', 'LIKE', "KPV-{$yearMonth}%")
            ->orderByRaw('CAST(SUBSTRING(no_rujukan, -4) AS UNSIGNED) DESC')
            ->value('no_rujukan');

        $sequence = 1;
        if ($latestNoRujukan) {
            // Extract sequence from existing no_rujukan (format: KPV-YY-MMXXXX)
            $parts = explode('-', $latestNoRujukan);
            if (count($parts) >= 3) {
                $lastSequence = intval(substr($parts[2], 2)); // Remove MM prefix and convert to int
                $sequence = $lastSequence + 1;
            }
        }

        // Format: KPV-YY-MMXXXX (e.g., KPV-25-090001)
        return sprintf('KPV-%02d-%02d%04d', $year % 100, $month, $sequence);
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function kdpReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kdp_reviewed_by');
    }

    public function ppwReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ppw_reviewed_by');
    }

    public function kcsptReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kcspt_reviewed_by');
    }

    public function ppnJplsReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ppn_jpls_reviewed_by');
    }

    public function pplReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ppl_reviewed_by');
    }

    public function kclReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kcl_reviewed_by');
    }

    public function pkSptReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pk_spt_reviewed_by');
    }

    public function skl(): BelongsTo
    {
        return $this->belongsTo(Skl::class, 'no_lesen_skl', 'no_lesen_skl');
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(Vessel::class, 'no_lesen_skl', 'no_pendaftaran');
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSubmitted($query)
    {
        return $query->whereIn('status', ['submitted', 'under_review', 'approved', 'rejected']);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'submitted');
    }

    // Accessors
    public function getApplicantNameAttribute()
    {
        return $this->jenis_pemilikan === 'individu' 
            ? $this->nama_pemilik_individu 
            : $this->nama_pemilik_vesel_syarikat;
    }

    public function getApplicantEmailAttribute()
    {
        return $this->jenis_pemilikan === 'individu' 
            ? $this->alamat_emel_individu 
            : $this->alamat_emel_pejabat_syarikat;
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'draft' => 'Draf',
            'submitted' => 'Diserahkan',
            'under_review' => 'Dalam Semakan',
            'approved' => 'Lulus',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status)
        };
    }

    public function getVesselAreaAttribute()
    {
        $length = (float) $this->panjang_vesel;
        $width = (float) $this->lebar_vesel;
        return $length * $width; // m²
    }

    public function requiresTechnicalMeeting()
    {
        return $this->vessel_area > 6000; // >6000 m²
    }

    // Get vessel no (No. Tetap Vesel)
    public function getVesselNoAttribute()
    {
        // For new vessels, this would be generated after approval
        // For now, we can use a combination of application data
        if ($this->vessel && $this->vessel->vessel_no) {
            return $this->vessel->vessel_no;
        }

        // Generate based on permohonan data if vessel not created yet
        return $this->no_rujukan ? str_replace('KPV', 'VES', $this->no_rujukan) : '-';
    }

    // Get zone information
    public function getZoneAttribute()
    {
        if ($this->vessel && $this->vessel->zon) {
            return $this->vessel->zon;
        }

        // Determine zone based on application data or defaults
        if ($this->muatan_vesel) {
            if ($this->muatan_vesel <= 20) {
                return 'C2';
            } elseif ($this->muatan_vesel <= 40) {
                return 'C3';
            } else {
                return 'A';
            }
        }

        return 'C2'; // Default zone
    }

    // Get application type name (Nama Permohonan)
    public function getApplicationTypeAttribute()
    {
        // Check if this is for existing vessel (Terpakai Tempatan) or new vessel (Bina Baru)
        if ($this->no_lesen_skl && $this->skl) {
            return 'Permohonan Kelulusan Perolehan Vesel SKL (Terpakai Tempatan)';
        } else {
            return 'Permohonan Kelulusan Perolehan Vesel SKL (Bina Baru)';
        }
    }
    
    // Helper method to get current application status and stage
    public function getCurrentStatusAttribute()
    {
        // Check if application is in appeal process
        if ($this->appeal_status === 'pending') {
            // Determine which stage the appeal is currently at
            if ($this->pk_spt_status && $this->pk_spt_reviewed_at) {
                if (in_array($this->pk_spt_status, ['disokong', 'diluluskan'])) {
                    return ['stage' => 'PK-SPT', 'status' => 'Rayuan Lulus', 'class' => 'success', 'can_download' => false, 'is_appeal' => true];
                } elseif (in_array($this->pk_spt_status, ['tidak_disokong', 'tidak_diluluskan'])) {
                    return ['stage' => 'PK-SPT', 'status' => 'Rayuan Ditolak', 'class' => 'danger', 'can_download' => false, 'is_appeal' => true];
                }
            }
            
            // Check where the appeal is currently being reviewed
            if ($this->kcl_reviewed_at) {
                return ['stage' => 'KCL', 'status' => 'Permohonan Rayuan', 'class' => 'warning', 'can_download' => false, 'is_appeal' => true];
            }
            if ($this->ppl_reviewed_at) {
                return ['stage' => 'PPL', 'status' => 'Permohonan Rayuan', 'class' => 'warning', 'can_download' => false, 'is_appeal' => true];
            }
            if ($this->ppn_jpls_reviewed_at) {
                return ['stage' => 'PPN/JPLS', 'status' => 'Permohonan Rayuan', 'class' => 'warning', 'can_download' => false, 'is_appeal' => true];
            }
            if ($this->kcspt_reviewed_at) {
                return ['stage' => 'KCSPT', 'status' => 'Permohonan Rayuan', 'class' => 'warning', 'can_download' => false, 'is_appeal' => true];
            }
            if ($this->ppw_reviewed_at) {
                return ['stage' => 'PPW', 'status' => 'Permohonan Rayuan', 'class' => 'warning', 'can_download' => false, 'is_appeal' => true];
            }
            if ($this->kdp_reviewed_at) {
                return ['stage' => 'KDP', 'status' => 'Permohonan Rayuan', 'class' => 'warning', 'can_download' => false, 'is_appeal' => true];
            }
            if ($this->reviewed_at) {
                return ['stage' => 'FAD', 'status' => 'Permohonan Rayuan', 'class' => 'warning', 'can_download' => false, 'is_appeal' => true];
            }
            
            // Appeal just submitted, awaiting FAD review
            return ['stage' => 'FAD', 'status' => 'Permohonan Rayuan', 'class' => 'warning', 'can_download' => false, 'is_appeal' => true];
        }

        // Check final status first - PK-SPT is the final decision point
        if ($this->pk_spt_status && $this->pk_spt_reviewed_at) {
            // Handle both old and new status values for PK-SPT
            if (in_array($this->pk_spt_status, ['disokong', 'diluluskan'])) {
                // If Surat Keputusan has been generated, show can_download = true
                $canDownload = !empty($this->surat_keputusan_number);
                return ['stage' => 'PK-SPT', 'status' => 'Lulus', 'class' => 'success', 'can_download' => $canDownload];
            } elseif (in_array($this->pk_spt_status, ['tidak_disokong', 'tidak_diluluskan'])) {
                // Even rejected applications can have Surat Keputusan for official rejection letter
                $canDownload = !empty($this->surat_keputusan_number);
                return ['stage' => 'PK-SPT', 'status' => 'Ditolak', 'class' => 'danger', 'can_download' => $canDownload];
            } elseif ($this->pk_spt_status === 'tidak_lengkap') {
                return ['stage' => 'PK-SPT', 'status' => 'Tidak Lengkap', 'class' => 'warning', 'can_download' => false];
            }
        }
        
        // Check KCL status (Sokongan: Disokong/Tidak Disokong/Tidak Lengkap)
        if ($this->kcl_reviewed_at) {
            if (in_array($this->kcl_status, ['disokong', 'diluluskan'])) {
                return ['stage' => 'KCL', 'status' => 'Disokong', 'class' => 'success', 'can_download' => false];
            } elseif (in_array($this->kcl_status, ['tidak_disokong', 'tidak_diluluskan'])) {
                return ['stage' => 'KCL', 'status' => 'Tidak Disokong', 'class' => 'danger', 'can_download' => false];
            } elseif ($this->kcl_status === 'tidak_lengkap') {
                return ['stage' => 'KCL', 'status' => 'Tidak Lengkap', 'class' => 'warning', 'can_download' => false];
            }
        }
        
        // Check PPL status (Sokongan: Disokong/Tidak Disokong/Tidak Lengkap)
        if ($this->ppl_reviewed_at) {
            if (in_array($this->ppl_status, ['disokong', 'diluluskan'])) {
                return ['stage' => 'PPL', 'status' => 'Disokong', 'class' => 'success', 'can_download' => false];
            } elseif (in_array($this->ppl_status, ['tidak_disokong', 'tidak_diluluskan'])) {
                return ['stage' => 'PPL', 'status' => 'Tidak Disokong', 'class' => 'danger', 'can_download' => false];
            } elseif ($this->ppl_status === 'tidak_lengkap') {
                return ['stage' => 'PPL', 'status' => 'Tidak Lengkap', 'class' => 'warning', 'can_download' => false];
            }
        }
        
        // Check PPN/JPLS status (Sokongan: Disokong/Tidak Disokong/Tidak Lengkap)
        if ($this->ppn_jpls_reviewed_at) {
            if (in_array($this->ppn_jpls_status, ['disokong', 'diluluskan'])) {
                return ['stage' => 'PPN/JPLS', 'status' => 'Disokong', 'class' => 'success', 'can_download' => false];
            } elseif (in_array($this->ppn_jpls_status, ['tidak_disokong', 'tidak_diluluskan'])) {
                return ['stage' => 'PPN/JPLS', 'status' => 'Tidak Disokong', 'class' => 'danger', 'can_download' => false];
            } elseif ($this->ppn_jpls_status === 'tidak_lengkap') {
                return ['stage' => 'PPN/JPLS', 'status' => 'Tidak Lengkap', 'class' => 'warning', 'can_download' => false];
            }
        }
        
        // Check KCSPT status
        if ($this->kcspt_reviewed_at) {
            if ($this->kcspt_status === 'lengkap') {
                return ['stage' => 'KCSPT', 'status' => 'Lengkap', 'class' => 'success', 'can_download' => false];
            } elseif ($this->kcspt_status === 'tidak_lengkap') {
                return ['stage' => 'KCSPT', 'status' => 'Tidak Lengkap', 'class' => 'warning', 'can_download' => false];
            }
        }
        
        // Check PPW status
        if ($this->ppw_reviewed_at) {
            if ($this->ppw_status === 'lengkap') {
                return ['stage' => 'PPW', 'status' => 'Lengkap', 'class' => 'success', 'can_download' => false];
            } elseif ($this->ppw_status === 'tidak_lengkap') {
                return ['stage' => 'PPW', 'status' => 'Tidak Lengkap', 'class' => 'warning', 'can_download' => false];
            }
        }
        
        // Check KDP status (Sokongan: Disokong/Tidak Disokong/Tidak Lengkap)
        if ($this->kdp_reviewed_at) {
            if (in_array($this->kdp_status, ['disokong', 'diluluskan'])) {
                return ['stage' => 'KDP', 'status' => 'Disokong', 'class' => 'success', 'can_download' => false];
            } elseif (in_array($this->kdp_status, ['tidak_disokong', 'tidak_diluluskan'])) {
                return ['stage' => 'KDP', 'status' => 'Tidak Disokong', 'class' => 'danger', 'can_download' => false];
            } elseif ($this->kdp_status === 'tidak_lengkap') {
                return ['stage' => 'KDP', 'status' => 'Tidak Lengkap', 'class' => 'warning', 'can_download' => false];
            }
        }
        
        // Check FAD status
        if ($this->reviewed_at) {
            if ($this->status === 'approved') {
                return ['stage' => 'FAD', 'status' => 'Lulus', 'class' => 'success', 'can_download' => false];
            } elseif ($this->status === 'rejected') {
                return ['stage' => 'FAD', 'status' => 'Ditolak', 'class' => 'danger', 'can_download' => false];
            }
        }
        
        // Default - submitted but not yet reviewed
        if ($this->submitted_at) {
            return ['stage' => 'FAD', 'status' => 'Menunggu Semakan', 'class' => 'info', 'can_download' => false];
        }
        
        return ['stage' => 'Draf', 'status' => 'Belum Diserahkan', 'class' => 'secondary', 'can_download' => false];
    }
}
