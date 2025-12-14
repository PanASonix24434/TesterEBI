<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UserRole extends Pivot
{
    protected $table = 'user_role';   // your table name
    public $incrementing = false;     // no auto-increment PK
    public $timestamps  = false;      // set true if you add created_at/updated_at

    protected $keyType = 'string';    // UUID strings
    protected $fillable = ['user_id', 'role_id'];
}
