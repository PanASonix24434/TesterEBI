<?php

namespace App\Models\BaseTransfer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class BaseTransferLog extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    const ACT_LENGKAP = 'Lengkap';
    const ACT_TIDAK_LENGKAP = 'Tidak Lengkap';
    const ACT_SOKONG = 'Sokong';
    const ACT_TIDAK_SOKONG = 'Tidak Sokong';
    const ACT_LULUS = 'Lulus';
    const ACT_TIDAK_LULUS = 'Tidak Lulus';
    const ACT_SAH = 'Sah';
    const ACT_PINDA = 'Pinda';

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
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'is_editing' => false,
    ];
	
    /**
    * The attributes that should be cast to native types.
    *
    * @var array
    */
   protected $casts = [
        'is_editing' => 'boolean',
   ];
}
