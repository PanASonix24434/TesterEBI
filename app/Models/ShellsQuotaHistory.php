<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class ShellsQuotaHistory extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;
    protected $table = 'shells_quota_histories';


    protected $guarded = [
    
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    
    public function status(){
        return $this->belongsTo(CodeMaster::class, 'status_id', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'created_by', ownerKey: 'id');
    }
    
}
