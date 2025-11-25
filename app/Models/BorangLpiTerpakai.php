<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BorangLpiTerpakai extends Model
{
    use HasFactory;

    protected $table = 'borang_lpi_terpakai';

    protected $fillable = [
        'uuid',
        'ref_no',
        'application_id',
        'inspector_id',
        'status',

        // NO. TETAP VESEL Section (BRS Compliant)
        'no_tetap_vesel_ditebuk',
        'no_tetap_vesel_dicat_terang',
        'no_tetap_vesel_di_bumbung',
        'no_tetap_vesel_comment',

        // TANDA PENUKUL BESI Section (BRS Compliant)
        'tanda_penukul_besi',
        'tanda_penukul_besi_text',
        'tanda_penukul_besi_comment',

        // TIN PLATE Section (BRS Compliant)
        'tin_plate',
        'tin_plate_text',
        'tin_plate_comment',

        // RUMAH KEMUDI Section (BRS Compliant)
        'rumah_kemudi',
        'rumah_kemudi_jenis',
        'rumah_kemudi_comment',

        // BUTIRAN UKURAN VESEL & ENJIN Section (BRS Compliant)
        'panjang_semasa_pemeriksaan',
        'panjang_catatan',
        'lebar_semasa_pemeriksaan',
        'lebar_catatan',
        'dalam_semasa_pemeriksaan',
        'dalam_catatan',
        'muatan_semasa_pemeriksaan',
        'muatan_catatan',
        'kuasa_enjin_semasa_pemeriksaan',
        'kuasa_enjin_catatan',
        'no_siri_enjin_semasa_pemeriksaan',
        'no_siri_enjin_catatan',

        // Vessel Pictures
        // Gambar Vesel (Keep existing)
        'vessel_picture_left_path',
        'vessel_picture_right_path',
        'vessel_picture_front_path',
        'vessel_picture_back_path',
        'vessel_picture_overall_path',

        // Engine Information
        'engine_type',
        'engine_model',
        'engine_power_hp',
        'engine_number',
        'pev_no',
        'engine_condition',
        'engine_comment',

        // Engine Pictures
        'engine_picture_path',
        'engine_no_picture_path',
        'pev_no_picture_comment',
        'turbo_picture_path',
        'generator_picture_path',

        // Navigation Equipment
        'has_gps',
        'has_echo_sounder',
        'has_radar',
        'has_sat_navigation',
        'has_sonar',
        'has_fish_finder',
        'has_radio_wireless',
        'has_atur',
        'navigation_comment',

        // Safety Equipment
        'life_jacket_qty',
        'life_jacket_condition',
        'life_buoy_qty',
        'life_buoy_condition',
        'fire_extinguisher_qty',
        'fire_extinguisher_condition',
        'navigation_lights_qty',
        'navigation_lights_condition',
        'life_raft_qty',
        'life_raft_condition',
        'safety_comment',

        // Fishing Equipment
        'main_fishing_gear',
        'additional_fishing_gear',
        'net_mesh_size',
        'fishing_gear_found',
        'vessel_condition',
        'vessel_origin',
        'hull_material',
        'vessel_type',
        'fishing_equipment_comment',

        // Inspection Details
        'inspection_date',
        'inspection_location',
        'attendance_form',
        'vessel_inspection_picture',
        'inspector_owner_picture',
        'inspection_result',
        'inspector_notes',
        'inspector_recommendation',
        'officer_acknowledgment',
        'applicant_acknowledgment',
        'completed_at',
    ];

    protected $casts = [
        'uuid' => 'string',
        // BRS Compliant Field Casts
        'no_tetap_vesel_ditebuk' => 'string',
        'no_tetap_vesel_dicat_terang' => 'string',
        'no_tetap_vesel_di_bumbung' => 'string',
        'tanda_penukul_besi' => 'string',
        'tin_plate' => 'string',
        'rumah_kemudi' => 'string',
        'rumah_kemudi_jenis' => 'string',
        'panjang_semasa_pemeriksaan' => 'decimal:2',
        'lebar_semasa_pemeriksaan' => 'decimal:2',
        'dalam_semasa_pemeriksaan' => 'decimal:2',
        'muatan_semasa_pemeriksaan' => 'decimal:2',
        'kuasa_enjin_semasa_pemeriksaan' => 'decimal:2',
        'engine_power_hp' => 'decimal:2',
        'has_gps' => 'boolean',
        'has_echo_sounder' => 'boolean',
        'has_radar' => 'boolean',
        'has_sat_navigation' => 'boolean',
        'has_sonar' => 'boolean',
        'has_fish_finder' => 'boolean',
        'has_radio_wireless' => 'boolean',
        'has_atur' => 'boolean',
        'life_jacket_qty' => 'integer',
        'life_buoy_qty' => 'integer',
        'fire_extinguisher_qty' => 'integer',
        'navigation_lights_qty' => 'integer',
        'life_raft_qty' => 'integer',
        'net_mesh_size' => 'decimal:2',
        'inspection_date' => 'date',
        'officer_acknowledgment' => 'boolean',
        'applicant_acknowledgment' => 'boolean',
        'completed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function application()
    {
        return $this->belongsTo(PermohonanPerolehanVeselSklTerpakai::class, 'application_id');
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    // Helper methods
    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case 'draft':
                return '<span class="badge bg-warning">Draf</span>';
            case 'completed':
                return '<span class="badge bg-success">Selesai</span>';
            default:
                return '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>';
        }
    }

    public function getInspectionResultBadgeAttribute()
    {
        switch ($this->inspection_result) {
            case 'lulus':
                return '<span class="badge bg-success">Lulus</span>';
            case 'tidak_lulus':
                return '<span class="badge bg-danger">Tidak Lulus</span>';
            default:
                return '<span class="badge bg-secondary">Belum Diperiksa</span>';
        }
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function canEdit()
    {
        return $this->status === 'draft';
    }

    // Scope methods
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeByInspector($query, $inspectorId)
    {
        return $query->where('inspector_id', $inspectorId);
    }

    public function scopeByResult($query, $result)
    {
        return $query->where('inspection_result', $result);
    }
}