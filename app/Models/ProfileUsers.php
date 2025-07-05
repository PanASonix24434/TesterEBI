<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//Copy dari Model sedia ada
use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class ProfileUsers extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    const STATUS_SUBMITTED = 'submitted';
    const STATUS_VERIFIED = 'verified';
    const STATUS_UNVERIFIED = 'unverified';
    const STATUS_INACTIVE = 'inactive';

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
    //Isikan column table di sini
    protected $fillable = [
        'name',
        'icno',
        'address1',
        'address2',
        'address3',
        'poskod',
        'district',
        'state',
        'age',
        'gender',
        'user_type',
        'no_phone',
        'no_phone_office',
        'religion',
        'race',
        'wedding_status',
        'oku_status',
        'email',
        'no_vesel',
        'document',
        'is_active',
        'bumiputera_status',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'is_active' => true,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vessels()
    {
        return $this->belongsToMany(Vessel::class, 'profile_user_vessel')
            ->withPivot('role', 'status');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class, 'object_id')
            ->where('object_type', 'profile_user');
    }

    public function managedVessels()
    {
        return $this->vessels()
            ->wherePivot('role', 'manager')
            ->orderBy('vessels.vessel_no');
    }

    public function isSubmitted()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function isVerified()
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    public function isUnverified()
    {
        return $this->status === self::STATUS_UNVERIFIED;
    }

    public function isDeactivated()
    {
        return $this->status === self::STATUS_INACTIVE;
    }


}
