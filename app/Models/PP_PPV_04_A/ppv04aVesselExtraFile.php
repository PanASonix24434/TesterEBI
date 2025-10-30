<?php

namespace App\Models\PP_PPV_04_A;

use App\Models\User;
use App\Models\ProfileUsers;
use App\Models\Vessel;
use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ppv04aVesselExtraFile extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'ppv04a_vessel_extra_file';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Since the table does not have a conventional 'id' primary key,
     * we must inform Eloquent about this.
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
        'application_id',
        'file_path',
        'file_name',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        // It's often good practice to hide the raw file path
        'file_path',
    ];

    /**
     * Get the application that this extra file belongs to.
     */
    public function application(): BelongsTo
    {
        // Assuming the model is named ppv04aVesselApplication
        return $this->belongsTo(ppv04aVesselApplication::class, 'application_id');
    }
}