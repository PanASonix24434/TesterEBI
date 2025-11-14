<?php

namespace App\Models\Kru;

use App\Traits\UuidKey;
use Kyslik\ColumnSortable\Sortable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\LicenseApplication\FishermanMerit;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NelayanMarin extends Model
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
    ];
	
    /**
    * The attributes that should be cast to native types.
    *
    * @var array
    */
    protected $casts = [
        'registration_start' => 'date',
        'registration_end' => 'date',
    ];

    public function fishermanMerits()
    {
        return $this->hasMany(FishermanMerit::class);
    }
}
