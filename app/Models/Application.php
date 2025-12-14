<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Support\GeneratesReferenceNumber;
use App\Support\HasStatusBadge;

class Application extends Model
{
    use HasFactory, SoftDeletes, GeneratesReferenceNumber, HasStatusBadge;

    protected $table = 'applications';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'vessel_id',
        'application_status_id',
        'application_type_id',
        'procurement_id',
        'reference_no',
        'status',
        'entity_id',
        'is_active',
        'is_appeal',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['created_at', 'updated_at', 'deleted_at'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function vessel()
    {
        return $this->belongsTo(Vessel::class, 'vessel_id');
    }

    public function status_application()
    {
        return $this->belongsTo(Codemaster::class, 'application_status_id');
    }

    public function type()
    {
        return $this->belongsTo(Codemaster::class, 'application_type_id');
    }

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function appointments()
    {
        return $this->hasMany(ApplicationAppointment::class);
    }

    public function latestAppointment()
    {
        return $this->hasOne(ApplicationAppointment::class)
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time');
    }

    public function inspection()
    {
        return $this->hasOne(Inspection::class);
    }

    public function receipts()
    {
        return $this->hasMany(ApplicationReceipt::class);
    }

    public function receiptsGrandTotal(): float
    {
        // Pull each receipt's persisted total + an items sum fallback in one go
        $rows = $this->receipts()
            ->withSum('items as items_sum', 'amount')   // adds $receipt->items_sum
            ->get(['id', 'total_amount']);

        return (float) $rows->sum(function ($r) {
            return !is_null($r->total_amount)
                ? (float) $r->total_amount
                : (float) ($r->items_sum ?? 0);
        });
    }

    public function pin()
    {
        return $this->hasOne(ApplicationPin::class);
    }

    public function applicationType()
    {
        return $this->belongsTo(CodeMaster::class, 'application_type_id', 'id');
    }

    public function application()
    {
        return $this->hasMany(Application::class, 'vessel_id', 'id');
    }

    public function license()
    {
        return $this->hasOne(ApplicationLicense::class, 'application_id', 'id');
    }

    public function licenses()
    {
        return $this->hasMany(ApplicationLicense::class, 'application_id', 'id');
    }

    public function procurement()
    {
        return $this->hasOne(Procurement::class, 'id', 'procurement_id');
    }

    public function applicationStatus()
    {
        return $this->belongsTo(CodeMaster::class, 'application_status_id', 'id');
    }

}
