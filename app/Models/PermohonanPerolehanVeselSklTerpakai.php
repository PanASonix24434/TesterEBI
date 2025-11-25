<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PermohonanPerolehanVeselSklTerpakai extends Model
{
    use HasFactory;

    protected $table = 'permohonan_perolehan_vesel_skl_terpakai';

    protected $fillable = [
        'uuid',
        'no_rujukan',
        'user_id',
        'jenis_pemilikan',

        // Applicant details (individu)
        'applicant_name',
        'ic',
        'nationality',
        'race',
        'religion',
        'phone',
        'email',
        'alamat_1',
        'alamat_2',
        'poskod',
        'daerah',
        'negeri',

        // Company details (syarikat)
        'nama_syarikat',
        'alamat_semasa_syarikat',
        'alamat_surat_syarikat',
        'poskod_syarikat',
        'daerah_syarikat',
        'negeri_syarikat',
        'telefon_syarikat',
        'faks_syarikat',
        'email_syarikat',
        'tarikh_daftar_syarikat',
        'jenis_syarikat',
        'no_pendaftaran_syarikat',
        'status_syarikat',
        'pengarah_syarikat',
        'pemegang_saham',
        'status_perniagaan',
        'penglibatan_industri',
        'kewangan_syarikat',
        'no_akaun_lhdn',

        // License information
        'no_lesen_skl',
        'application_type',

        // Project details
        'anggaran_kos_projek',
        'punca_kewangan',
        'bilangan_vesel',

        // Vessel registration fields
        'vesel_pernah_berdaftar',
        'no_pendaftaran_asal',
        'tahun_pembinaan',

        // Vessel 1 details
        'jenis_vesel_1',
        'status_vesel_1',
        'no_pendaftaran_vesel_1',
        'negeri_asal_vesel_1',
        'pelabuhan_asal_vesel_1',
        'jenis_kulit_1',
        'panjang_vesel_1',
        'lebar_vesel_1',
        'kedalaman_vesel_1',
        'muatan_vesel_1',
        'jenis_enjin_1',
        'model_enjin_1',
        'kuasa_kuda_1',
        'no_enjin_1',
        'jenama_enjin_1',

        // Vessel 2 fields removed to save database space

        // Document uploads for Terpakai
        'dokumen_surat_jual_beli',
        'dokumen_salinan_lesen_skl',
        'dokumen_buku_lesen_geran',

        // LPI integration
        'lpi_1_ref_number',
        'lpi_1_inspection_date',
        'lpi_1_valid',
        'lpi_1_status',
        'lpi_2_ref_number',
        'lpi_2_inspection_date',
        'lpi_2_valid',
        'lpi_2_status',

        // Status tracking
        'status',
        'submitted_at',

        // Review fields
        'fa_status', 'fa_notes', 'fa_reviewed_at', 'fa_reviewer_id',
        'kdp_status', 'kdp_notes', 'kdp_reviewed_at', 'kdp_reviewer_id',
        'ppw_status', 'ppw_notes', 'ppw_reviewed_at', 'ppw_reviewer_id',
        'kcspt_status', 'kcspt_notes', 'kcspt_reviewed_at', 'kcspt_reviewer_id',
        'ppn_status', 'ppn_notes', 'ppn_reviewed_at', 'ppn_reviewer_id',
        'jpls_status', 'jpls_notes', 'jpls_reviewed_at', 'jpls_reviewer_id',
        'ppl_status', 'ppl_notes', 'ppl_reviewed_at', 'ppl_reviewer_id',
        'kcl_status', 'kcl_notes', 'kcl_reviewed_at', 'kcl_reviewer_id',
        'pk_spt_status', 'pk_spt_notes', 'pk_spt_reviewed_at', 'pk_spt_reviewer_id',
        'kpp_file', 'kpp_ref_no',
        'letter_generated_at', 'letter_generated_by',
        'mesyuarat_data',

        // Overall status fields
        'overall_status',
        'completed_at',

        // Decision letter
        'surat_keputusan_number',
        'surat_keputusan_generated_at',

        // Inspection letter (Surat Pemeriksaan)
        'surat_pemeriksaan_ref',
        'surat_pemeriksaan_generated_at',
        'surat_pemeriksaan_generated_by',

        // Appeal process
        'rayuan_requested',
        'rayuan_justification',
        'rayuan_submitted_at',
        'rayuan_status',
        'rayuan_notes',
        'rayuan_decided_at',
    ];

    protected $casts = [
        'uuid' => 'string',
        'tarikh_daftar_syarikat' => 'date',
        'anggaran_kos_projek' => 'decimal:2',
        'bilangan_vesel' => 'integer',
        'tahun_pembinaan' => 'integer',
        'panjang_vesel_1' => 'decimal:2',
        'lebar_vesel_1' => 'decimal:2',
        'kedalaman_vesel_1' => 'decimal:2',
        'muatan_vesel_1' => 'decimal:2',
        'kuasa_kuda_1' => 'decimal:2',
        // Vessel 2 casts removed
        'lpi_1_inspection_date' => 'datetime',
        'lpi_1_valid' => 'boolean',
        'lpi_2_inspection_date' => 'date',
        'lpi_2_valid' => 'boolean',
        'submitted_at' => 'datetime',
        'fa_reviewed_at' => 'datetime',
        'kdp_reviewed_at' => 'datetime',
        'ppw_reviewed_at' => 'datetime',
        'kcspt_reviewed_at' => 'datetime',
        'ppn_reviewed_at' => 'datetime',
        'jpls_reviewed_at' => 'datetime',
        'ppl_reviewed_at' => 'datetime',
        'kcl_reviewed_at' => 'datetime',
        'pk_spt_reviewed_at' => 'datetime',
        'letter_generated_at' => 'datetime',
        'surat_keputusan_generated_at' => 'datetime',
        'surat_pemeriksaan_generated_at' => 'datetime',
        'rayuan_requested' => 'boolean',
        'rayuan_submitted_at' => 'datetime',
        'rayuan_decided_at' => 'datetime',
        'completed_at' => 'datetime',
        'mesyuarat_data' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
            if (empty($model->no_rujukan)) {
                $model->no_rujukan = $model->generateNoRujukan();
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'fa_reviewer_id');
    }

    public function faReviewer()
    {
        return $this->belongsTo(User::class, 'fa_reviewer_id');
    }

    public function kdpReviewer()
    {
        return $this->belongsTo(User::class, 'kdp_reviewer_id');
    }

    public function ppwReviewer()
    {
        return $this->belongsTo(User::class, 'ppw_reviewer_id');
    }

    public function kcsptReviewer()
    {
        return $this->belongsTo(User::class, 'kcspt_reviewer_id');
    }

    public function ppnReviewer()
    {
        return $this->belongsTo(User::class, 'ppn_reviewer_id');
    }

    public function jplsReviewer()
    {
        return $this->belongsTo(User::class, 'jpls_reviewer_id');
    }

    public function ppnJplsReviewer()
    {
        return $this->belongsTo(User::class, 'ppn_reviewer_id');
    }

    public function pplReviewer()
    {
        return $this->belongsTo(User::class, 'ppl_reviewer_id');
    }

    public function kclReviewer()
    {
        return $this->belongsTo(User::class, 'kcl_reviewer_id');
    }

    public function pkSptReviewer()
    {
        return $this->belongsTo(User::class, 'pk_spt_reviewer_id');
    }

    // Helper methods
    private function generateNoRujukan()
    {
        $year = date('y');
        $month = date('m');

        // Find the last no_rujukan for current year and month
        $lastApplication = static::where('no_rujukan', 'like', "KPV-{$year}-{$month}%")
            ->orderBy('no_rujukan', 'desc')
            ->first();

        if ($lastApplication && $lastApplication->no_rujukan) {
            // Extract sequence number from last no_rujukan
            preg_match('/KPV-\d{2}-\d{2}(\d{4})/', $lastApplication->no_rujukan, $matches);
            $sequence = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
        } else {
            $sequence = 1;
        }

        return sprintf('KPV-%s-%s%04d', $year, $month, $sequence);
    }

    // LPI validation methods
    public function checkLpiValidity($vesselNumber = 1)
    {
        $field = "lpi_{$vesselNumber}_inspection_date";
        $validField = "lpi_{$vesselNumber}_valid";

        if ($this->$field) {
            $inspectionDate = Carbon::parse($this->$field);
            $sixMonthsAgo = Carbon::now()->subMonths(6);
            $isValid = $inspectionDate->greaterThan($sixMonthsAgo);

            $this->$validField = $isValid;
            $this->save();

            return $isValid;
        }

        return false;
    }

    public function getLpiStatusAttribute()
    {
        $vessel1Valid = $this->lpi_1_valid;
        $vessel2Valid = $this->bilangan_vesel > 1 ? $this->lpi_2_valid : true;

        return $vessel1Valid && $vessel2Valid;
    }

    // Status helper methods
    public function canSubmit()
    {
        // For initial submission, only check if status is draft
        // LPI validation will be handled by FA during semakan
        return $this->status === 'draft';
    }

    public function isUnderReview()
    {
        return in_array($this->status, [
            'submitted', 'fa_review', 'kdp_review', 'ppw_review',
            'kcspt_review', 'ppn_review', 'ppl_review', 'kcl_review', 'pk_spt_review'
        ]);
    }

    public function isCompleted()
    {
        return in_array($this->pk_spt_status, ['disokong', 'tidak_disokong']);
    }

    // Scope methods
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSubmitted($query)
    {
        return $query->whereIn('status', ['submitted', 'under_review', 'approved', 'rejected']);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeForFaReview($query)
    {
        return $query->where('status', 'submitted')
                    ->whereNull('fa_status');
    }

    public function scopeForKdpReview($query)
    {
        return $query->where('status', 'fa_review') // Forwarded from FA after LPI passed
                    ->where('fa_status', 'lengkap') // FA has completed review
                    ->where('lpi_1_status', 'lulus') // LPI must have passed
                    ->whereNotNull('lpi_1_ref_number'); // Must have LPI reference
    }

    public function scopeNeedingLpiValidation($query)
    {
        return $query->where(function($q) {
            $q->where('lpi_1_valid', false)
              ->orWhere(function($subQ) {
                  $subQ->where('bilangan_vesel', '>', 1)
                       ->where('lpi_2_valid', false);
              });
        });
    }

    public function scopeForPpwReview($query)
    {
        return $query->where('kdp_status', 'disokong')
                    ->whereNull('ppw_status')
                    ->whereRaw('UPPER(negeri_asal_vesel_1) = ?', ['SARAWAK']);
    }

    public function scopeForKcsptReview($query)
    {
        return $query->where(function($q) {
                $q->where('kdp_status', 'disokong')
                  ->where(function($subQ) {
                      $subQ->whereNull('ppw_status')
                           ->whereRaw('UPPER(negeri_asal_vesel_1) != ?', ['SARAWAK'])
                           ->orWhere('ppw_status', 'lulus');
                  });
            })
            ->whereNull('kcspt_status');
    }

    public function scopeForPpnReview($query)
    {
        return $query->where('kcspt_status', 'lulus')
                    ->whereRaw('UPPER(negeri_asal_vesel_1) != ?', ['SARAWAK'])
                    ->whereNull('ppn_status');
    }

    public function scopeForJplsReview($query)
    {
        return $query->where('kcspt_status', 'lulus')
                    ->where('negeri_asal_vesel_1', 'Sarawak')
                    ->whereNull('ppn_status');
    }

    public function scopeForPplReview($query)
    {
        return $query->where('ppn_status', 'disokong')
                    ->whereNull('ppl_status');
    }

    public function scopeForKclReview($query)
    {
        return $query->where('ppl_status', 'disokong')
                    ->whereNull('kcl_status');
    }

    public function scopeForPkSptReview($query)
    {
        return $query->where('kcl_status', 'disokong')
                    ->whereNull('pk_spt_status');
    }

    public function inspectionTracking()
    {
        return $this->hasOne(InspectionDateTracking::class, 'application_id');
    }

    public function lpiInspectionReport()
    {
        return $this->hasOne(LpiInspectionReport::class, 'application_id');
    }
}
