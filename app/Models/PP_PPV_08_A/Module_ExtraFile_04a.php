<?php

namespace App\Models\PP_PPV_08_A;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Module_ExtraFile_04a extends Model
{
    use SoftDeletes;

    protected $table = 'module__extra_file_04a';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'table_name',
        'record_id',
        'file_path',
        'file_name',
        'created_by'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($m) {
            if (!$m->getKey())
                $m->{$m->getKeyName()} = (string) Str::uuid();
        });
    }

    public function scopeForRecord($q, string $table, string $uuid)
    {
        return $q->where('table_name', $table)->where('record_id', $uuid);
    }
}