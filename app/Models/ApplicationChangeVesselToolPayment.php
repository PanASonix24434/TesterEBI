<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationChangeVesselToolPayment extends Model
{
    protected $table = 'application_change_vessel_tool_payment';
    public $timestamps = true;

    protected $fillable = [
        'id_application',
        'no_resit',
        'bukti_bayaran',
        'butiran',
        'jumlah',
        'created_by',
        'created_at',
    ];
    
}
