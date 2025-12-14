<?php

namespace App\Models\ElaunSaraHidupNelayanDarat;


use App\Traits\UuidKey;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EshndBankChangeDoc extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    const DOC_ALL = [
      //   self::DOC_PIC,
      //   self::DOC_IC,
      //   self::DOC_PKN,
      //   self::DOC_KWSP,
      //   self::DOC_POLICE_REPORT,
      //   self::DOC_KPN_PIC,
      //   self::DOC_SIASATAN
    ];

    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;
	
    /**
    * The attributes that should be cast to native types.
    *
    * @var array
    */
   protected $casts = [
      //    'application_approved_date' => 'date',
   ];
}
