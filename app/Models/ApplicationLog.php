<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use InvalidArgumentException;

class ApplicationLog extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    /** Fixed values for review_status */
    public const ACT_LENGKAP = 'LENGKAP';
    public const ACT_TIDAK_LENGKAP = 'TIDAK LENGKAP';

    public const ACT_SOKONG = 'SOKONG';
    public const ACT_TIDAK_SOKONG = 'TIDAK SOKONG';

    public const ACT_SAH = 'SAH';
    public const ACT_TIDAK_SAH = 'TIDAK SAH';

    public const ACT_LULUS = 'LULUS';
    public const ACT_TIDAK_LULUS = 'TIDAK LULUS';

    public const ACT_PERLU = 'PERLU';
    public const ACT_TIDAK_PERLU = 'TIDAK PERLU';

    public const ACT_SAH_PINDA = 'SAH & PINDA TARIKH PEMERIKSAAN';

    public const ACT_REKOD_RESIT = 'RESIT PEMBAYARAN';

    public const ACT_PERMOHONAN_BARU = 'PERMOHONAN BARU';

    public const ACT_SHIP_SURVEYOR = 'PEMERIKSA VESEL';

    public const ACT_RAYUAN = 'RAYUAN';



    /** Fast lookup set */
    public const REVIEW_STATUS_VALUES = [
        self::ACT_LENGKAP,
        self::ACT_TIDAK_LENGKAP,
        self::ACT_SOKONG,
        self::ACT_TIDAK_SAH,
        self::ACT_TIDAK_SOKONG,
        self::ACT_SAH,
        self::ACT_LULUS,
        self::ACT_PERLU,
        self::ACT_TIDAK_PERLU,
        self::ACT_TIDAK_SAH,
        self::ACT_TIDAK_LULUS,
        self::ACT_SAH_PINDA,
        self::ACT_REKOD_RESIT,
        self::ACT_PERMOHONAN_BARU,
        self::ACT_SHIP_SURVEYOR,
        self::ACT_RAYUAN,
    ];

    protected $fillable = [
        'application_id',
        'application_status_id',
        'remarks',
        'review_status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // --- Relationships ---
    public function application()
    {
        return $this->belongsTo(Application::class);
    }
    public function status()
    {
        return $this->belongsTo(Codemaster::class, 'application_status_id');
    }

    // app/Models/ApplicationLog.php
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Convenience accessor
    public function getCreatorEntityNameAttribute(): ?string
    {
        return $this->creator?->entity?->name;
    }

    // --- Guard: only allow known constants ---
    public function setReviewStatusAttribute($value): void
    {
        if ($value !== null && !in_array($value, self::REVIEW_STATUS_VALUES, true)) {
            throw new InvalidArgumentException("Invalid review_status: {$value}");
        }
        $this->attributes['review_status'] = $value;
    }
}
