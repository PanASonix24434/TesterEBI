<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class ApplicationKru extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'app_type',  //1 = Baru, 2 = Ganti Kru
        'fullname',
        'icno',
        'vessel_no',
        'warganegara_type',  //1 = Warganegara, 2 = Pemastautin Tetap
        'country_name',
        'jawatan_id',
        'address1',
        'address2',
        'address3',
        'postcode',
        'city',
        'state_id',
        'mobile_no',
        'phone_no',
        'email',
        'declaration',
        'pin_no',
        'ssd_no',
        'status_id',      
    ];
}
