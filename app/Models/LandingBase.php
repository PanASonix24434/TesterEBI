<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Kyslik\ColumnSortable\Sortable;

class LandingBase extends Model
{
    use UuidKey, SoftDeletes, Sortable;

    const FISHERYTYPE_MARINE = 'marine';
    const FISHERYTYPE_LAND = 'land';
    // protected $table = 'landing_bases';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'fishery_type',
        'state_id',
        'district_id',
        'parliament_id',
        'parliament_seat_id',
        'entity_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // Relationships (adjust class names/namespaces if needed)

    public function state()
    {
        return $this->belongsTo(CodeMaster::class, 'state_id');
    }

    public function district()
    {
        return $this->belongsTo(CodeMaster::class, 'district_id');
    }

    public function parliament()
    {
        return $this->belongsTo(Parliament::class, 'parliament_id');
    }

    public function dun()
    {
        return $this->belongsTo(ParliamentSeat::class, 'parliament_seat_id');
    }

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

}
