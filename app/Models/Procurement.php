<?php

// app/Models/ApplicationProcurement.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Procurement extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'procurements';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'application_id',
        'zone',
        'procurement_type_id',
        'state_id',
        'procurement_reference_no',
        'entity_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    public function applicationHas()
    {
        return $this->hasOne(Application::class, 'procurement_id', 'id');
    }

    public function procurementTypeCodemaster()
    {
        return $this->belongsTo(CodeMaster::class, 'procurement_type_id', 'id');
    }


    public function codeMaster()
    {
        return $this->belongsTo(Entity::class, 'entity_id', 'id');
    }

}
