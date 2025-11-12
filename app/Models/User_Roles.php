<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class User_Roles extends Model
{
    use HasFactory, HasUuids;

    /** Table & PK */
    protected $table = 'user_role';
    protected $primaryKey = 'id';
    public $incrementing = false;          // UUID primary key
    protected $keyType = 'string';

    /** Mass assignment */
    protected $fillable = [
        'user_id',
        'role_id',

    ];

    /** Relationships (adjust model names/namespaces if different) */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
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
}
