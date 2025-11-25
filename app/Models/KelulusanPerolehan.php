<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KelulusanPerolehan extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'kelulusan_perolehan';

    protected $fillable = [
        'no_rujukan',
        'user_id',
        'jenis_permohonan',
        'status',
        'tarikh_mula',
        'tarikh_tamat',
        'remarks',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'tarikh_mula' => 'date',
        'tarikh_tamat' => 'date',
        'approved_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function permits()
    {
        return $this->hasMany(Permit::class, 'kelulusan_perolehan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function perakuans()
    {
        return $this->hasMany(Perakuan::class, 'kelulusan_perolehan_id');
    }
}

