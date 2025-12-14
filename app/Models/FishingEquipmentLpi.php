<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FishingEquipmentLpi extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_GROUP = 'group';
    public const TYPE_EQUIPMENT = 'equipment';

    protected $table = 'fishing_equipment_lpis';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'parent_id',
        'type',
        'equipment_code',
        'name',
        'fee_west',
        'fee_east',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'fee_west' => 'decimal:2',
        'fee_east' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (! $model->getKey()) {
                $model->setAttribute($model->getKeyName(), (string) Str::uuid());
            }

            if (! $model->getAttribute('created_by')) {
                $model->setAttribute('created_by', User::getAdminUser()->id);
            }
        });

        static::updating(function (self $model): void {
            $model->setAttribute('updated_by', Auth::id() ?? User::getAdminUser()->id);
        });

        static::deleting(function (self $model): void {
            if (method_exists($model, 'isForceDeleting') && $model->isForceDeleting()) {
                return;
            }

            $model->setAttribute('deleted_by', Auth::id() ?? User::getAdminUser()->id);
            $model->saveQuietly();
        });

        static::restoring(function (self $model): void {
            $model->setAttribute('deleted_by', null);
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function scopeGroups($query)
    {
        return $query->where('type', self::TYPE_GROUP);
    }

    public function scopeEquipments($query)
    {
        return $query->where('type', self::TYPE_EQUIPMENT);
    }
}
