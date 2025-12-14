<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingDeclaration\LandingActivityType;

class LandingActivityTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		// race
        LandingActivityType::seed('PANCING', true, 1);
        LandingActivityType::seed('MEMASANG ALAT', false, 2);
        LandingActivityType::seed('MENGANGKAT ALAT', true, 3);
        LandingActivityType::seed('MEMBAIKI VESEL / PERALATAN', false, 4);
    }
}