<?php

namespace App\Models\User;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class UserBankAccount extends Model
{
    use SoftDeletes;

    protected $table = 'user_bank_accounts';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'account_number',
        'account_owner',
        'bank_code_cm_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // Boot to assign UUID automatically
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    /** Relationships */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bankCode()
    {
        return $this->belongsTo(CodeMaster::class, 'bank_code_cm_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
