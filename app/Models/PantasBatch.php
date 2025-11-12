<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PantasBatch extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pantas_batches';

    protected $fillable = [
        'batch_code',
        'title',
        'start_date',
        'end_date',
        'is_completed',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'start_date'   => 'date',
        'end_date'     => 'date',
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

    public function certificates()
    {
        return $this->hasMany(PantasCertificate::class, 'pantas_batch_id', 'id');
    }

    
}
