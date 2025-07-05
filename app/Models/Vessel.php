<?php

namespace App\Models;

use App\Traits\HasAuditField;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vessel extends Model
{
    use HasFactory, HasAuditField, SoftDeletes;

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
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
        'start_date' => 'datetime',
        'end_date' => 'datetime',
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

    public function applicationsV2()
    {
        return $this->belongsToMany(ApplicationV2::class, 'application_v2_vessel', 'vessel_id', 'application_id');
    }

    public function profileUsers()
    {
        return $this->belongsToMany(ProfileUser::class, 'profile_user_vessel')
            ->withPivot('role', 'status');
    }

    public function owners()
    {
        return $this->profileUsers()
            ->wherePivot('role', 'owner')
            ->wherePivot('status', 'verified');
    }

    public function managers()
    {
        return $this->profileUsers()
            ->wherePivot('role', 'manager')
            ->wherePivot('status', 'verified');
    }

    public function addOwner($profile_user_id, $status = 'verified')
    {
        return $this->profileUsers()
            ->attach($profile_user_id, [
                'role' => 'owner',
                'status' => $status,
            ]);
    }

    public function addManager($profile_user_id, $status = 'verified')
    {
        return $this->profileUsers()
            ->attach($profile_user_id, [
                'role' => 'manager',
                'status' => $status,
            ]);
    }

    public function removeManager($profile_user_id = null, $status = null)
    {
        $query = $this->profileUsers()->wherePivot('role', 'manager');

        if ($profile_user_id) {
            $query->where('profile_user_id', $profile_user_id);
        }
        if ($status) {
            $query->wherePivot('status', $status);
        }

        $ids = $query->pluck('profile_user_id')->toArray();

        return $this->profileUsers()->detach($ids);
    }

    public function updateManagerStatus($profile_user_id, $status)
    {
        return $this->profileUsers()
            ->updateExistingPivot($profile_user_id, [
                'status' => $status,
            ]);
    }

    public function isQuotaFull($exclude_profile_user_id = null)
    {
        $query = $this->managers();
        if ($exclude_profile_user_id) {
            $query->where('id', '<>', $exclude_profile_user_id);
        }
        return $query->exists();
    }
}
