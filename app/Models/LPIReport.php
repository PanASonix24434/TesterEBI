<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class LpiReport extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    protected $fillable = [
        'application_sampan_id',
    ];

    public function allLpiReports() //return all
    {
        return $this->hasMany(LPIReport::class);
    }
    
    public function lpiReport() //return latest
    {
        return $this->hasOne(LPIReport::class)->latestOfMany();
    }
    
}
