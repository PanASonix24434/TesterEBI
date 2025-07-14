<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationSampanPaymentReceiptItem extends Model
{
    protected $table = 'application_sampan_payment_receipt_items';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'application_id',
        'item_name',
        'item_cost',
    ];

    public function application()
    {
        return $this->belongsTo(ApplicationSampan::class, 'application_id');
    }
}

