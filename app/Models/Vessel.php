<?php

namespace App\Models;

<<<<<<< HEAD
use App\Models\Application;
use App\Models\ApplicationV2;
use App\Models\CodeMaster;
use App\Models\Inspection;
use App\Models\ProfilePentadbirHarta;
use App\Models\ProfileUser;
use App\Models\SupportDocument\CauseLetter;
use App\Models\User;
use App\Traits\HasAuditField;
use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use App\Models\Kru\ForeignCrew;
use App\Models\Kru\NelayanMarin;
>>>>>>> testerebi/pali_MS04&MS05_2

class Vessel extends Model
{
    use HasFactory, HasAuditField, SoftDeletes, UuidKey;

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
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    ];

<<<<<<< HEAD
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * Determine the maximum number of crews allowed (Buku Dasar pg.180).
     */
    public function maximumKru(): ?int
=======
    //calculation based on buku dasar page 180
    public function maximumKru()
>>>>>>> testerebi/pali_MS04&MS05_2
    {
        $peralatan = CodeMaster::withTrashed()->find($this->peralatan_utama);
        $grt = $this->grt;

        if (!$peralatan || $grt === null) {
            return null;
        }

        $name = strtoupper(trim($peralatan->name_ms ?? $peralatan->name ?? ''));
        $grt = (float) $grt;

        if ($name === 'PUKAT TUNDA') {
            if ($grt < 40) {
                return 4;
            } elseif ($grt < 70) {
                return 7;
            } elseif ($grt < 100) {
                return 10;
            } elseif ($grt < 150) {
                return 12;
            }

            return 14;
        }

        if ($name === 'PUKAT JERUT') {
            if ($grt < 40) {
                return 15;
            } elseif ($grt < 70) {
                return 30;
            } elseif ($grt < 100) {
                return 35;
            } elseif ($grt < 150) {
                return 40;
            }

            return 45;
        }

        if ($grt < 40) {
            return 3;
        } elseif ($grt < 70) {
            return 10;
        } elseif ($grt < 100) {
            return 15;
        } elseif ($grt < 150) {
            return 20;
        }

        return 25;
    }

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

<<<<<<< HEAD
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

    public function state()
    {
        return $this->belongsTo(CodeMaster::class, 'state_id', 'id');
    }

    public function codemasterName(): ?string
    {
        return CodeMaster::whereKey($this->state_id)->value('name');
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class, 'vessel_id', 'id');
    }

    public function latestInspection()
    {
        return $this->hasOne(Inspection::class, 'vessel_id', 'id')->latestOfMany('created_at');
    }
=======
>>>>>>> testerebi/pali_MS04&MS05_2
}
