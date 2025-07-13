<?php

namespace App\Enums\SampanApplication;

class Status
{
    const TIDAK_DISOKONG = 0;
    const DISOKONG = 1;
    const TIDAK_LENGKAP = 2;

    public static function labels()
    {
        return [
            self::TIDAK_DISOKONG => 'Tidak Disokong',
            self::DISOKONG => 'Disokong',
            self::TIDAK_LENGKAP => 'Tidak Lengkap',
        ];
    }
}
