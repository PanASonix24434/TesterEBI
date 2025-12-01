<?php

namespace Database\Factories;

use App\Models\Vessel;
use App\Models\User;
use App\Models\Helper;
use App\Models\Entity; 
use App\Models\FishingEquipmentLpi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class VesselFactory extends Factory
{
    protected $model = Vessel::class;

    public static function zones(): array
    {
        return [
            'A', 'B', 'C', 'C1', 'C2', 'C3',
            'SAMPAN', 'SKL', 'MPPI',
            null,
        ];
    }

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-1 year', 'now');
        $end   = (clone $start)->modify('+6 months');

        $zoneValue = $this->faker->randomElement(self::zones());

        // ✅ 1 random equipment name (lighter than pluck every time)
        $equipment = FishingEquipmentLpi::where('type', 'equipment')
            ->inRandomOrder()
            ->value('name');

        // ✅ make both registration_no & no_pendaftaran SAME
        $regNo = strtoupper($this->faker->bothify('??-####-??'));

        return [
            'id' => (string) Str::uuid(),

            'user_id' => User::factory(),

            // default null (overridden by forEntity)
            'entity_id' => null,
            'state_id'  => null,

            'fishery_type' => $this->faker->randomElement(['land', 'marine', null]),

            // ✅ same value
            'registration_no' => $regNo,
            'no_pendaftaran'  => $regNo,

            'vessel_no' => $regNo,

            'in_country' => $this->faker->boolean(),

            // ✅ zon & zone always same
            'zon'  => $zoneValue,
            'zone' => $zoneValue,

            'grt' => $this->faker->randomFloat(2, 5, 200),

            // if peralatan_utama expects name, ok
            'peralatan_utama' => $equipment,

            // negeri will follow entity in forEntity()
            'negeri'    => null,

            'daerah'    => $this->faker->city(),
            'pangkalan' => $this->faker->company(),
            'bil_enjin' => $this->faker->numberBetween(1, 4),

            'kategori_vessel' => $this->faker->randomElement(['kecil', 'sederhana', 'besar', null]),

            'license_start' => $start->format('Y-m-d'),
            'license_end'   => $end->format('Y-m-d'),

            'is_active' => $this->faker->boolean(85),

            'pangkalan_utama_id'    => null,
            'pangkalan_tambahan_id' => null,
            'main_landing_base_id'  => null,
            'additional_landing_base_id'  => null,

            'start_date' => $start,
            'end_date'   => $end,

            'approval_no' => strtoupper($this->faker->bothify('APP-####/####')),

            'created_by' => null,
            'updated_by' => null,
            'deleted_by' => null,
        ];
    }

    public function zone(string $zone): static
    {
        return $this->state(fn () => [
            'zon'  => $zone,
            'zone' => $zone,
        ]);
    }

    public function sampan(): static
    {
        return $this->zone('SAMPAN');
    }

    public function active(): static
    {
        return $this->state(fn () => [
            'is_active' => true,
        ]);
    }

    public function forUser(User|string $user): static
    {
        $userId = $user instanceof User ? $user->id : $user;

        return $this->state(fn () => [
            'user_id' => $userId,
        ]);
    }

    public function forEntity(Entity|string $entity): static
    {
        $helper = new Helper();

        $entityModel = $entity instanceof Entity
            ? $entity
            : Entity::find($entity);

        $stateId = $entityModel?->state_id;

        return $this->state(fn () => [
            'entity_id' => $entityModel?->id,
            'state_id'  => $stateId,
            'negeri'    => $stateId
                ? $helper->getCodeMasterStateNameById($stateId)
                : null,
        ]);
    }
}
