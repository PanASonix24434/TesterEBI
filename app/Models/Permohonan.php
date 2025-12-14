<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Permohonan extends Model
{
    use HasFactory;

    // Disable auto-incrementing since primary key is UUID string
    public $incrementing = false;
    protected $keyType = 'string';

    // Automatically generate UUID when creating a new model instance
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (! $model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Mass assignable attributes
   protected $fillable = [
    'user_id',       // ADD THIS LINE
    'name',
    'saiz',
    'kuantiti',
    'daerah',
    'negeri',
    'wilayah',
    'tarikh',
    'status_semakan',
    'ulasan',
    'keputusan',
       'jumlah_kuota', 
       'jumlah_baki_kerang'
];


    /**
     * One-to-one relationship: one Permohonan has one Pengesahan
     */
    public function pengesahan()
    {
        return $this->hasOne(Pengesahan::class, 'permohonan_id', 'id');
        // 'permohonan_id' is FK in Pengesahan table
        // 'id' is PK in Permohonan table (default)
    }
    
    public function shells_quota()
{
    return $this->belongsTo(ShellsQuota::class, 'shells_quota_id');
}
    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}



}
