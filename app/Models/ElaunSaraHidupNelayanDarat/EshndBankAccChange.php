<?php

namespace App\Models\ElaunSaraHidupNelayanDarat;


use App\Traits\UuidKey;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EshndBankAccChange extends Model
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
    * The attributes that should be cast to native types.
    *
    * @var array
    */
   protected $casts = [
         'submitted_at' => 'date',
         'decision_at' => 'date',
   ];
}
