<?php

namespace App\Models\LPI;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class LpiFishingGear extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'lpi_fishing_gears';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lpi_inspection_id',
        'has_echo_sounder',
        'has_sonar',
        'has_net_hauler',
        'has_power_block',
        'fish_compartment_quantity',
        'has_rsw',
        'created_by','updated_by','deleted_by',
    ];

    protected $casts = [
        'has_echo_sounder' => 'bool',
        'has_sonar' => 'bool',
        'has_net_hauler' => 'bool',
        'has_power_block' => 'bool',
        'fish_compartment_quantity' => 'integer',
        'has_rsw' => 'bool',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            if (empty($m->id)) $m->id = (string) Str::uuid();
        });
    }

    public function inspection()
    {
        return $this->belongsTo(LpiInspection::class, 'lpi_inspection_id', 'id');
    }
}
