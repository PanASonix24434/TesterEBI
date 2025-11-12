<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
    
class Role extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    /** Table & PK */
    protected $table = 'roles';
    protected $primaryKey = 'id';
    public $incrementing = false;          // UUID primary key
    protected $keyType = 'string';

    /** Mass assignment */
    protected $fillable = [
        'name',
        'is_active',
        'quota',
        'level',
        'entity_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /** Attribute casting */
    protected $casts = [
        'is_active' => 'boolean',
        'quota' => 'integer',
        'level' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /** Relationships (adjust model names/namespaces if different) */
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

    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    /** Query scopes */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLevel($query, int $level)
    {
        return $query->where('level', $level);
    }

    // app/Models/Role.php
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_role', 'role_id', 'user_id')
            ->using(UserRole::class);
    }

}
