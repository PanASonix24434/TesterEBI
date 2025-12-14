<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
=======
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
>>>>>>> testerebi/pali_MS04&MS05_2

class KelulusanPerolehan extends Model
{
    use HasFactory;

<<<<<<< HEAD
    public $incrementing = false;
    protected $keyType = 'string';
=======
>>>>>>> testerebi/pali_MS04&MS05_2
    protected $table = 'kelulusan_perolehan';

    protected $fillable = [
        'no_rujukan',
<<<<<<< HEAD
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

=======
        'jenis_permohonan',
        'status',
        'tarikh_kelulusan',
        'tarikh_tamat',
        'user_id',
    ];

    protected $casts = [
        'tarikh_kelulusan' => 'date',
        'tarikh_tamat' => 'date',
    ];

>>>>>>> testerebi/pali_MS04&MS05_2
    public function permits()
    {
        return $this->hasMany(Permit::class, 'kelulusan_perolehan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

<<<<<<< HEAD
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function perakuans()
    {
        return $this->hasMany(Perakuan::class, 'kelulusan_perolehan_id');
    }
}

=======
    public function activePermits()
    {
        return $this->permits()->where('is_active', true);
    }

    public function isExpired()
    {
        return $this->tarikh_tamat->isPast();
    }

    public function isActive()
    {
        return $this->status === 'active' && !$this->isExpired();
    }
}
>>>>>>> testerebi/pali_MS04&MS05_2
