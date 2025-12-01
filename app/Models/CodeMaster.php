<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class CodeMaster extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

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
     * @var array
     */
    // App\Models\CodeMaster.php

    

    protected $fillable = [
        'parent_id',
        'parent_name',
        'type',
        'code',
        'name',
        'name_ms',
        'order',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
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

    /**
     * The sortable attributes.
     *
     * @var array
     */
    public $sortable = [
        'type',
        'code',
        'name',
        'name_ms',
    ];

    /**
     * Status sortable.
     *
     * @param $query
     * @param string $direction
     */
    public function statusSortable($query, $direction)
    {
        if ($direction == 'asc') {
            return $query->orderBy('is_active', 'DESC')->select('code_masters.*');
        } else {
            return $query->orderBy('is_active', 'ASC')->select('code_masters.*');
        }
    }

    public static function isOrder($code_master)
    {
        $rtn = false;
        foreach (CodeMaster::orderByOrder() as $item) {
            if (strcasecmp($code_master, $item) === 0) {
                $rtn = true;
                break;
            }
        }
        return $rtn;
    }

    public static function orderByOrder()
    {
        return array('races', 'citizenships', 'genders', 'academics');
    }

    public static function getCodeMasterIdByTypeName($type, $name)
    {
        return !empty(CodeMaster::where('type', $type)->where('name', $name)->first()) ? CodeMaster::where('type', $type)->where('name', $name)->first()->id : '';
    }

    /**
     * New method added for your scope filtering.
     * Get IDs of CodeMaster entries filtered by type and one or more codes.
     * 
     * @param string $type The type field to filter by.
     * @param string|array|null $codes One code or array of codes to filter by. If null, returns all IDs for type.
     * @return array IDs matching the criteria.
     */
    public static function getCodeMasterIdByTypeCode(string $type, $codes = null)
    {
        $query = self::where('type', $type);

        if ($codes !== null) {
            if (is_array($codes)) {
                $query->whereIn('code', $codes);
            } else {
                $query->where('code', $codes);
            }
        }

        return $query->pluck('id')->toArray();
    }

    public static function getCodeMasterByTypeParent($type, $parent)
    {

        $record = CodeMaster::where('type', $type)
            ->where('parent_id', $parent)
            ->get()->keyBy('code');

        return $record ?? '';;
    }

    public static function seed($type, $code, $name, $name_ms, $order = null, $parent = null, $parent_name = null)
    {
        $parent_id = null;

        if (!empty($parent)) {
            $items = json_decode($parent);
            $parent_model = CodeMaster::where('type', $items->type)->where('name', $items->name)->first();
            if (!empty($parent_model)) {
                $parent_id = $parent_model->id;
            }
        }

        if (!CodeMaster::seedExists($type, $name, $code, $parent_id)) {
            $code_master = new CodeMaster;
            $code_master->parent_id = $parent_id;
            $code_master->parent_name = $parent_name;
            $code_master->type = $type;
            $code_master->code = $code;
            $code_master->name = $name;
            $code_master->name_ms = $name_ms;
            $code_master->order = $order;
            $code_master->created_by = \App\Models\User::getAdminUser()->id;
            $code_master->updated_by = \App\Models\User::getAdminUser()->id;
            $code_master->save();
        }
    }

    public static function seedExists($type, $name, $code = null, $parent_id = null)
    {
        return false;
    }

    // Relations and other methods

    /**
     * The application premises that belong to the premise details.
     */
    public function application_premises()
    {
        return $this->belongsToMany('App\Models\ApplicationPremise', 'application_premise_details');
    }

    // public static function getApplicationTypeByCode($code)
    // {
    //     return self::where('type', 'application_type')
    //         ->where('code', $code)
    //         ->first();
    // }

    public function districts()
    {
        return $this->hasMany(CodeMaster::class, 'parent_id')->where('type', 'district');
    }

    public function state()
    {
        return $this->belongsTo(CodeMaster::class, 'parent_id')->where('type', 'state');
    }

    public static function getApplicationStatusByCode($code)
    {
        return self::where('type', 'application_status')
            ->where('code', $code)
            ->first();
    }

    public static function getCodeMastersByType(string $type)
    {
        return self::where('type', $type)->get();
    }

    public static function getSingleCodeMasterId(string $type, string $code)
    {
        return self::where('type', $type)
            ->where('code', $code)
            ->value('id'); // ✅ Returns a single ID (scalar)
    }

    public function jetties()
    {
        return $this->hasMany(\App\Models\NelayanDarat\Jetty::class, 'district_id');
    }
    public static function getApplicationTypeByCode(string|array $code)
    {
        $query = self::where('type', 'application_type');

        if (is_array($code)) {
            // returns a Collection of CodeMaster models
            return $query->whereIn('code', $code)->get();
        }

        // returns a single CodeMaster model or null
        return $query->where('code', $code)->first();
    }

    public static function getApplicationStatusFlowByCode(string|array $code, string $option = 'single'): CodeMaster|array|null
    {
        $q = self::query()->where('type', 'application_status_flow');

        if ($option === 'single') {
            if (!is_string($code) || $code === '') {
                return null;
            }
            return $q->where('code', $code)->first();
        } elseif ($option === 'array') {
            if (!is_array($code) || empty($code)) {
                return [];
            }
            return $q->whereIn('code', $code)->pluck('id')->all();
        }

        throw new \InvalidArgumentException('Option must be "single" or "array".');
    }
}
