<?php

namespace App\Models\PP_PPV_08_A;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Module_Log_04a extends Model
{
    use SoftDeletes;

    protected $table = 'module__log_04a';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'table_name',
        'record_id',
        'status_id',
        'sequence_no',
        'remarks',
        'review_flag',
        'support_flag',
        'decision_flag',
        'confirmation_flag',
        'actor_role',
        'semakan_value',
        'ulasan',
        'doc_confirm_no',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_active'
    ];

    protected $casts = [
        'review_flag' => 'boolean',
        'support_flag' => 'boolean',
        'decision_flag' => 'boolean',
        'confirmation_flag' => 'boolean',
        'is_active' => 'boolean',
        'doc_confirm_no' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($m) {
            if (!$m->getKey())
                $m->{$m->getKeyName()} = (string) Str::uuid();
        });
    }

    /* Scopes */
    public function scopeForRecord($q, string $table, string $uuid)
    {
        return $q->where('table_name', $table)->where('record_id', $uuid);
    }
}
