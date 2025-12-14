<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class ShellsQuotaPaymentDetails extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [
    
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function payment(){
        return $this->belongsTo(ShellsQuotaPayment::class, 'shells_quota_payment_id', 'id');
    }

    public function item(){
        return $this->belongsTo(CodeMaster::class, 'shell_quota_item_id', 'id');
    }

}
