<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Models\User;

class ZonABVesselPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_payment';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'application_id',
        'resit_no',
        'resit_pic_path',
        'created_by',
        'updated_by',
    ];

    public function application()
    {
        return $this->belongsTo(ZonABVesselApplication::class, 'application_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
