<?php

namespace App\Models\LPI;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LpiEngine extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'lpi_engines';

    // UUID PK
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lpi_inspection_id',

        // Main engine
        'engine_brand',
        'engine_model',
        'engine_has_turbo',
        'turbo_hp',
        'engine_no',
        'has_pev',
        'pev_no',

        // Files (main)
        'engine_picture_path',
        'engine_no_picture_path',
        'pev_no_picture_path',
        'turbo_picture_path',
        'generator_picture_path',

        // Additional engine
        'engine_brand_additional',
        'engine_model_additional',
        'engine_has_turbo_additional',
        'turbo_hp_additional',
        'engine_no_additional',
        'has_pev_additional',
        'pev_no_additional',

        // Files (additional)
        'engine_picture_path_additional',
        'engine_no_picture_path_additional',
        'pev_no_picture_path_additional',
        'turbo_picture_path_additional',
        'generator_picture_path_additional',

        // Auditable (if your macro fills these)
        'created_by',
        'updated_by',
        'deleted_by',
        // 'is_active' // only if your auditable macro includes it and you need mass assignment
    ];

    protected $casts = [
        // booleans
        'engine_has_turbo' => 'bool',
        'has_pev' => 'bool',
        'engine_has_turbo_additional' => 'bool',
        'has_pev_additional' => 'bool',

        // integers
        'turbo_hp' => 'integer',
        'turbo_hp_additional' => 'integer',
    ];

    /**
     * 1–1 back to LPI inspection.
     */
    public function lpiInspection()
    {
        return $this->belongsTo(\App\Models\LPI\LpiInspection::class, 'lpi_inspection_id', 'id');
    }
}
