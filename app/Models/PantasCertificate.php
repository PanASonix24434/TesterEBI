<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PantasCertificate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pantas_certificates';

    protected $fillable = [
        'pantas_batch_id',
        'user_id',
        'certificate_number',
        'issued_date',
        'expiry_date',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'issued_date' => 'date',
        'expiry_date' => 'date',
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($m) {
            if (empty($m->{$m->getKeyName()})) {
                $m->{$m->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function batch()
    {
        return $this->belongsTo(PantasBatch::class, 'pantas_batch_id', 'id');
    }

    
}
