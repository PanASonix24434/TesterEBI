<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidKey;

class VesselEquipment extends Model
{
    use HasFactory, UuidKey;

    protected $table = 'vessel_equipments';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'vessel_id',
        'name',
        'quantity',
        'created_by',
        'updated_by',
    ];

    public function vessel()
    {
        return $this->belongsTo(Vessel::class, 'vessel_id');
    }
}