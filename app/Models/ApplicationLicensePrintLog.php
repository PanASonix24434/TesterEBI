<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ApplicationLicensePrintLog extends Model
{
    use HasUuids;

    protected $table = 'application_license_print_logs';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ssd_no',       
        'defect_type',   
        'reason',    
        'is_active',
        'is_appeal',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['created_at', 'updated_at', 'deleted_at'];


}
