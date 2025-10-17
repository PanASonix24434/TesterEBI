<?php

namespace App\Models;

use App\Models\NelayanDarat\Jetty;
use App\Models\NelayanDarat\River;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class darat_base_jetty_history extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'darat_base_jetty_histories';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'jetty_base_id',
        'jetty_id',
        'user_id',
        'state_id',
        'district_id',
        'river_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function jettyBase()
    {
        return $this->belongsTo(darat_base_jetties::class, 'jetty_base_id');
    }

      public function jetty()
    {
        return $this->belongsTo(Jetty::class, 'jetty_id');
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

    public function state()
    {
        return $this->belongsTo(CodeMaster::class, 'state_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo(CodeMaster::class, 'district_id', 'id');
    }

    public function river()
    {
        return $this->belongsTo(River::class, 'river_id', 'id');
    }

    protected $appends = ['state_name', 'district_name', 'jetty_name', 'river_name'];

    public function getStateNameAttribute()
    {
        return $this->state?->name ?? '-';
    }

    public function getDistrictNameAttribute()
    {
        return $this->district?->name ?? '-';
    }

    public function getJettyNameAttribute()
    {
        return $this->jetty?->name ?? '-';
    }

    public function getRiverNameAttribute()
    {
        return $this->river?->name ?? '-';
    }
}
