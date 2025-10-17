<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BaseModel extends Model
{
    use SoftDeletes{
        SoftDeletes::runSoftDelete as protected laravelSoftDelete;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
                $model->updated_by = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });
    }

    protected function runSoftDelete()
    {
        if (auth()->check()) {
            $this->deleted_by = auth()->id();
        }
        // $this->deleted_at = now();
        $this->timestamps = false;
        $this->save();

        $this->laravelSoftDelete();

    }
}
