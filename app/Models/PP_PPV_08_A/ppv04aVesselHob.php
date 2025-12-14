<?php

namespace App\Models\PP_PPV_08_A;

use App\Models\User;
use App\Models\PP_PPV_08_A\ppv04aVesselApplication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ppv04aVesselHob extends Model
{
    use SoftDeletes;

    public const TABLE = 'mesyuarat_100_04a';

    protected $table = self::TABLE;

    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'uuid',
        'user_id',
        'lapor_100',
        'Lapor_HOB',
        'semakan_hob',
        'akuan_permohon',
        'akuan_pkej',
        'ulasan_hob',
        'ulasan_kcspt',
        'ulasan_ppl',
        'ulasan_kcpl',
        'ulasan_pkspt',
        'is_active',
        'patuh_11',
        'catat_11',
        'patuh_12',
        'catat_12',
        'patuh_13',
        'catat_13',
        'patuh_14',
        'catat_14',
        'patuh_15',
        'catat_15',
        'patuh_16',
        'catat_16',
        'patuh_17',
        'catat_17',
        'patuh_18',
        'catat_18',
        'patuh_19',
        'catat_19',
        'patuh_110',
        'catat_110',
        'patuh_111',
        'catat_111',
        'patuh_112',
        'catat_112',
        'patuh_113',
        'catat_113',
        'patuh_21',
        'catat_21',
        'patuh_22',
        'catat_22',
        'patuh_23',
        'catat_23',
        'patuh_24',
        'catat_24',
        'patuh_25',
        'catat_25',
        'patuh_26',
        'catat_26',
        'patuh_27',
        'catat_27',
        'patuh_28',
        'catat_28',
        'ulasan_kcbio',
        'akuan_kcbio',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'akuan_permohon' => 'boolean',
        'akuan_pkej' => 'boolean',
        'ulasan_hob' => 'boolean',
        'ulasan_kcspt' => 'boolean',
        'ulasan_ppl' => 'boolean',
        'ulasan_kcpl' => 'boolean',
        'ulasan_pkspt' => 'boolean',
        'is_active' => 'boolean',
        'akuan_kcbio' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function application()
    {
        return $this->belongsTo(ppv04aVesselApplication::class, 'uuid', 'id');
    }
}
