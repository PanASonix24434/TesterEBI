<?php

// app/Models/ApplicationAppointment.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class ApplicationAppointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'application_appointments';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'application_id',
        'appointment_type',
        'appointment_date',
        'appointment_time',
        'location',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i', // keeps only time part
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
        'deleted_at'       => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Convenience accessor: combine date + time into a Carbon
    public function getAppointmentAtAttribute(): ?Carbon
    {
        if (!$this->appointment_date || !$this->appointment_time) {
            return null;
        }
        // Combine in app timezone; adjust if you store timezone separately
        $date = $this->appointment_date->format('Y-m-d');
        $time = Carbon::parse($this->appointment_time)->format('H:i:s');
        return Carbon::createFromFormat('Y-m-d H:i:s', "$date $time", config('app.timezone'));
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function type()
    {
        return $this->belongsTo(Codemaster::class, 'appointment_type_id');
    }
}
