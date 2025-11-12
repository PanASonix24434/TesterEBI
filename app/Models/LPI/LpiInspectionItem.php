<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class LpiInspectionItem extends Model
{
    use SoftDeletes;

    // Eloquent will default to `lpi_inspection_items`
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'inspection_id',
        'kumpulan_peralatan',
        'nama_peralatan',
        'kuantiti',
        'catatan',
        'display_order',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function inspection()
    {
        return $this->belongsTo(Inspection::class);
    }
}
