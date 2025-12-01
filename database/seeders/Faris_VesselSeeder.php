<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vessel;
use App\Models\Entity; // ✅ change to your real entity model if different

class Faris_VesselSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ YOU PROVIDE THESE
        $userId   = 'f4181647-920b-4ee0-ba87-60ed7e3c80b5';
        $entityId = 'c5edbb05-05a0-4419-9c21-46ab126f08ea';

        // fetch entity you provide
        $entity = Entity::findOrFail($entityId);

        // 1) random vessels for that user + entity (state follows entity)
        Vessel::factory()
            ->count(10)
            ->forUser($userId)
            ->forEntity($entity)
            ->create();

        // 2) one user has all zones under same entity
        foreach (['A','B','C','C1','C2','C3','SAMPAN','SKL','MPPI'] as $z) {
            Vessel::factory()
                ->forUser($userId)
                ->forEntity($entity)
                ->zone($z)
                ->create();
        }
    }
}
