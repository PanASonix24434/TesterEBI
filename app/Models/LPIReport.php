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

    /**
     * The sampan application this report belongs to.
     */
    public function application()
    {
        return $this->belongsTo(ApplicationSampan::class, 'application_sampan_id');
    }

    /**
     * All fields for this report.
     */
    public function fields()
    {
        return $this->hasMany(LpiField::class, 'lpi_report_id');
    }

    /**
     * Only file-type fields that have a value.
     */
    public function uploadedFiles()
    {
        return $this->hasMany(LpiField::class, 'lpi_report_id')
                    ->whereNotNull('value')
                    ->where('is_file', 1);
    }
}
