<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

<<<<<<< HEAD
//Copy dari Model sedia ada
=======
>>>>>>> testerebi/pali_MS04&MS05_2
use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use App\Models\User; 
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
<<<<<<< HEAD
    //Isikan column table di sini
    protected $fillable = [
=======
    
     protected $fillable = [
        'user_id',
>>>>>>> testerebi/pali_MS04&MS05_2
        'name',
        'icno',
        'address1',
        'address2',
        'address3',
        'poskod',
        'district',
        'state',
<<<<<<< HEAD
=======
        'parliament',
        'parliament_seat',
>>>>>>> testerebi/pali_MS04&MS05_2
        'age',
        'gender',
        'user_type',
        'no_phone',
        'no_phone_office',
        'religion',
        'race',
        'wedding_status',
<<<<<<< HEAD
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
=======
        'email',
        'salinan_ic',
        'no_vesel',
        'document',
        'is_active',
        'oku_status',
        'bumiputera_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'verified_at',
        'verify_status',
        'verification_modal_shown',
        'ulasan',
        'type_id',
        'ref',
        'phone_code',
        'phone',
        'phone_office_code',
        'phone_office',
        'gender_id',
        'religion_id',
        'race_id',
        'marital_status_id',
        'status',
        'is_bumiputera',
        'is_active_ajim',
        'secondary_phone_number',
        'secondary_address_1',
        'secondary_address_2',
        'secondary_address_3',
        'secondary_postcode',
        'secondary_district',
        'secondary_state',
>>>>>>> testerebi/pali_MS04&MS05_2
    ];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
   
    /**
     * The model's default values for attributes.
     *
     * @var array
     */

     public function user()
    {
<<<<<<< HEAD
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
=======
        return $this->belongsTo(User::class, 'user_id');
    }

    public function negeri()
   {
        return $this->belongsTo(CodeMaster::class, 'state');
   }

    public function daerah()
   {
        return $this->belongsTo(CodeMaster::class, 'district');
   }

  protected function getCodeMasterName($type, $value)
    {
        return CodeMaster::where('type', $type)
            ->where('id', $value)
            ->value('name'); // Change 'name' if your label column is different
    }

    public function getDistrictNameAttribute()
    {
        return $this->getCodeMasterName('district', $this->district);
    }

    public function getSecondaryDistrictNameAttribute()
    {
        return $this->getCodeMasterName('district', $this->secondary_district);
    }

    public function getStateNameAttribute()
    {
        return $this->getCodeMasterName('state', $this->state);
    }

    public function getSecondaryStateNameAttribute()
    {
        return $this->getCodeMasterName('state', $this->secondary_state);
    }

>>>>>>> testerebi/pali_MS04&MS05_2


}
