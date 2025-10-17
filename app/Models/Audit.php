<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    protected $fillable = ['type', 'action', 'data'];

    public static function log($type, $action, $data = null)
    {
        self::create([
            'type' => $type,
            'action' => $action,
            'data' => json_encode($data),
        ]);
    }
}
