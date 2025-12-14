<?php

namespace App\Models\PP_PPV_08_A;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Models\User;

class ppv04aVesselPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04a_vessel_payment';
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
        return $this->belongsTo(ppv04aVesselApplication::class, 'application_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lineItems()
    {
        return $this->hasMany(ppv04aVesselPaymentInfo::class, 'payment_id');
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
