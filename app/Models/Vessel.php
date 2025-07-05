<?php

namespace App\Models;

use App\Traits\UuidKey;
use App\Models\Kru\ForeignCrew;

use App\Models\Kru\NelayanMarin;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Database\Eloquent\Model;
use App\Models\SupportDocument\CauseLetter;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
    protected $fillable = [
        'user_id',
        'fishery_type',
        'registration_no',
        'state_id',
        'base_id',
        'zone',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    //calculation based on buku dasar page 180
    public function maximumKru()
    {
        //check equipment and grt exist
        $peralatan_utama = CodeMaster::withTrashed()->find($this->peralatan_utama);
        $grt = $this->grt;
        if ($peralatan_utama == null || $grt == null) return null;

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

    public function pentadbirHartaProfiles()
    {
    return $this->belongsToMany(ProfilePentadbirHarta::class, 'profile_pentadbir_harta_vessel');
    }

    public function causeLetter()
    {
        return $this->hasMany(CauseLetter::class);
    }

      public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'vessel_id', 'id');
    }

     public function application()
    {
        return $this->hasOne(Application::class, 'vessel_id', 'id');
    }

    // FIX: belongsTo(foreignKey, ownerKey) is ('state_id','id')
    public function state()
    {
        return $this->belongsTo(CodeMaster::class, 'state_id', 'id');
    }

    // Optional helper
    public function codemasterName(): ?string
    {
        return CodeMaster::whereKey($this->state_id)->value('name');
    }

    // Keep ONE hasMany name for consistency
    public function inspections()
    {
        return $this->hasMany(Inspection::class, 'vessel_id', 'id');
    }
 
    // NEW: a singleton to get the latest inspection
    public function latestInspection()
    {
        // choose the column that defines "latest": 'created_at' or 'inspection_date'
        return $this->hasOne(Inspection::class, 'vessel_id', 'id')->latestOfMany('created_at');
        // or ->latestOfMany('inspection_date')
    }

}
