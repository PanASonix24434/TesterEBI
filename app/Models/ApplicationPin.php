<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApplicationPin extends Model
{
    use SoftDeletes;

    protected $table = 'application_pins';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'application_id',
        'pin_hash',
        'pin_encrypted',
        'pin_plain',
        'attempts',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = ['expires_at' => 'datetime'];
    protected $hidden = ['pin_hash', 'pin_encrypted'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public static function randomPin(int $length = 6): string
    {
        $length = max(1, min($length, 12));
        $pin = '';
        for ($i = 0; $i < $length; $i++) {
            $pin .= (string) random_int(0, 9); // secure RNG
        }
        return $pin;
    }

    public static function setRandomPinForApplication(\App\Models\Application $application, int $length = 6, ?\DateTimeInterface $expiresAt = null): string
    {
        $plain = self::randomPin($length);

        $record = $application->pin ?: new self([
            'id' => (string) Str::uuid(),
            'application_id' => $application->id,
            'created_by' => auth()->id(),
        ]);

        $record->pin_hash = Hash::make($plain);
        $record->pin_encrypted = Crypt::encryptString($plain);
        $record->pin_plain = $plain;
        $record->attempts = 0;
        $record->expires_at = $expiresAt;
        $record->updated_by = auth()->id();
        $record->save();

        return $plain;
    }

}
