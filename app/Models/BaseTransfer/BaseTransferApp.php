<?php

namespace App\Models\BaseTransfer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class BaseTransferApp extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    //application_types code
    const CODEPK01 = 'PP-PK-01'; //PERMOHONAN PINDAH PANGKALAN TETAP
    const CODEPK02 = 'PP-PK-02'; //PERMOHONAN PANGKALAN SEMENTARA
    const CODEPK03 = 'PP-PK-03'; //PERMOHONAN PANGKALAN TAMBAHAN C3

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
    ];
	
    /**
    * The attributes that should be cast to native types.
    *
    * @var array
    */
   protected $casts = [
       'check_date_suggestion' => 'date',
       'check_date_locked' => 'date',
       'transfer_check_date_suggestion' => 'date',
       'transfer_check_date_locked' => 'date',
       'submitted_at' => 'datetime',
   ];
}
