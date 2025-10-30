<?php

namespace App\Models\PP_PPV_04_A;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;
use App\Models\PP_PPV_04_A\mesyuarat_50_04a;
use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
use App\Models\PP_PPV_04_A\kelulusan_04a;

use App\Models\PP_PPV_04_A\Module_Log_04a;
use App\Models\PP_PPV_04_A\Module_Archive_04a;
use App\Models\PP_PPV_04_A\Module_ExtraFile_04a;

use App\Models\User;
use App\Models\ProfileUsers;
use App\Models\Vessel;
use App\Models\CodeMaster;

class permohonan_04a extends Model
{
    use SoftDeletes;

    protected $table = 'permohonan_04a';
    public const MODULE_TABLE = 'permohonan_04a';
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    // ----- Status constants (kept from your version) -----
    const STATUS_DALAM_PROSES = 'Dalam Proses';
    const STATUS_SEMAKAN_SELESAI = 'Selesai Semakan';
    const STATUS_KICKOFF_SELESAI = 'Selesai Kick-off';
    const STATUS_MESYUARAT_50 = 'Selesai Mesyuarat 50%';
    const STATUS_MESYUARAT_100 = 'Selesai Mesyuarat 100%';
    const STATUS_KELULUSAN = 'Menunggu Kelulusan';
    const STATUS_DILULUSKAN = 'Diluluskan';
    const STATUS_BAYARAN = 'Selesai Bayaran';

    protected $fillable = [
        'uuid',

        // --- New (Miza-style) linkage & workflow fields ---
        'user_id',
        'vessel_id',
        'application_type_id',     // CodeMaster.id (type)
        'application_status_id',   // CodeMaster.id (status)
        'ref_no',
        'sequence_no',
        'status',
        'is_ganti_kulit',
        'is_appeal',
        'is_complete',
        'is_approved',

        // --- Your existing columns ---
        'no_kelulusan_perolehan',
        'no_pendaftaran_vesel',
        'nama_pemilik_vesel',
        'no_rujukan',
        'status_permohonan',
        'jenis_permohonan',
        'tarikh_permohonan',
        'nombor_kelulusan_perolehan',
        'cadangan_limbungan',
        'general_arrangement_file',
        'surat_tempahan_file',
        'semakan_kcspt',
        'ulasan_kcspt',
        'semakan_pkej',
        'ulasan_pkej',
        'nombor_pengesahan_dokumen',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'read_by',
    ];

    protected $casts = [
        'is_ganti_kulit' => 'boolean',
        'is_appeal' => 'boolean',
        'is_complete' => 'boolean',
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
        'tarikh_permohonan' => 'date',
    ];

    public static function statusList()
    {
        return [
            self::STATUS_DALAM_PROSES,
            self::STATUS_SEMAKAN_SELESAI,
            self::STATUS_KICKOFF_SELESAI,
            self::STATUS_MESYUARAT_50,
            self::STATUS_MESYUARAT_100,
            self::STATUS_KELULUSAN,
            self::STATUS_DILULUSKAN,
            self::STATUS_BAYARAN,
        ];
    }

    // Auto-assign UUID if not set
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    // ----- Miza-style relationships -----

    public function user()
    {
        // Assumes permohonan_04a.user_id -> users.id
        return $this->belongsTo(User::class, 'user_id');
    }

    // (Optional) ProfileUsers linkage like Miza (named "users" in Miza’s model)
    public function users()
    {
        // ProfileUsers.user_id -> permohonan_04a.user_id
        return $this->belongsTo(ProfileUsers::class, 'user_id', 'user_id');
    }

    public function vessel()
    {
        // Assumes permohonan_04a.vessel_id -> vessel.id (UUID or numeric)
        return $this->belongsTo(Vessel::class, 'vessel_id', 'id');
    }

    public function applicationType()
    {
        // CodeMaster.id (type)
        return $this->belongsTo(CodeMaster::class, 'application_type_id');
    }

    public function applicationStatus()
    {
        // CodeMaster.id (status)
        return $this->belongsTo(CodeMaster::class, 'application_status_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
    public function moduleLogs()
    {
        return $this->hasMany(Module_Log_04a::class, 'record_id', 'uuid')
            ->where('table_name', self::MODULE_TABLE);
    }

    public function moduleArchives()
    {
        return $this->hasMany(Module_Archive_04a::class, 'record_id', 'uuid')
            ->where('table_name', self::MODULE_TABLE);
    }
    public function moduleExtraFiles()
    {
        return $this->hasMany(Module_ExtraFile_04a::class, 'record_id', 'uuid')
            ->where('table_name', self::MODULE_TABLE);
    }


    // ---------- helper -------------
    // Next sequence for logs
    public function nextLogSequence(): int
    {
        return (int) ($this->moduleLogs()->max('sequence_no') ?? 0) + 1;
    }

    // Quick create a log
    public function addLog(array $attrs): Module_Log_04a
    {
        return $this->moduleLogs()->create(array_merge([
            'table_name' => self::MODULE_TABLE,
            'record_id' => $this->uuid,
            'sequence_no' => $this->nextLogSequence(),
            'created_by' => auth()->id(),
        ], $attrs));
    }

    // Quick archive a file (expects already-stored $path and $name)
    public function addArchive(string $path, string $name): Module_Archive_04a
    {
        return $this->moduleArchives()->create([
            'table_name' => self::MODULE_TABLE,
            'record_id' => $this->uuid,
            'file_path' => $path,
            'file_name' => $name,
            'created_by' => auth()->id(),
        ]);
    }


    // --------- new add on for folow azim ---------

    // Miza-compatible aliases (simply forward to your shared relations)
    public function logs()
    {
        return $this->moduleLogs();
    }
    public function archives()
    {
        return $this->moduleArchives();
    }
    public function extraFiles()
    {
        return $this->moduleExtraFiles();
    }

    // So $application->general_arrangement_path works
    public function getGeneralArrangementPathAttribute()
    {
        return $this->general_arrangement_file; // stored path string
    }

    // So $application->appointment_shipyard_letter_path works
    public function getAppointmentShipyardLetterPathAttribute()
    {
        return $this->surat_tempahan_file; // stored path string
    }

    protected $appends = ['id']; // include in toArray()/JSON if you want

    public function getIdAttribute()
    {
        return $this->uuid; // read-only alias
    }



    // ----- Your existing step relationships -----

    public function mesyuaratKickoff()
    {
        return $this->hasOne(mesyuarat_kickoff_04a::class, 'uuid', 'uuid');
    }

    public function mesyuarat50()
    {
        return $this->hasOne(mesyuarat_50_04a::class, 'uuid', 'uuid');
    }

    public function mesyuarat100()
    {
        return $this->hasOne(mesyuarat_100_04a::class, 'uuid', 'uuid');
    }

    public function kelulusan()
    {
        return $this->hasOne(kelulusan_04a::class, 'uuid', 'uuid');
    }
}