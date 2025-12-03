<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeralatanTambahanSeedFull extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1) Find the user (by username) -- change username here if needed
        $username = '111111111111';
        $user = DB::table('users')->where('username', $username)->first();

        if (! $user) {
            $this->command->error("User with username {$username} not found. Aborting seeder.");
            return;
        }

        $this->command->info("Found user: {$user->id} ({$user->username})");

        // 2) Ensure there's an entity record to attach vessels to
        $entity = DB::table('entities')->first();
        if (! $entity) {
            $entityId = (string) Str::uuid();
            DB::table('entities')->insert([
                'id' => $entityId,
                'name' => 'Default Entity',
                'code' => 'DEFAULT',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $entity = DB::table('entities')->where('id', $entityId)->first();
            $this->command->info("Created default entity: {$entityId}");
        }

        // 3) Ensure code_masters has at least one entry to use for peralatan_utama (optional)
        $peralatan = DB::table('code_masters')->first();
        if (! $peralatan) {
            $cmId = (string) Str::uuid();
            DB::table('code_masters')->insert([
                'id' => $cmId,
                'type' => 'peralatan',
                'code' => 'PERALATAN_UTAMA_DEFAULT',
                'name' => 'Peralatan Default',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $peralatan = DB::table('code_masters')->where('id', $cmId)->first();
            $this->command->info("Created default code_master: {$cmId}");
        }

        // 4) Ensure profile_users for this user exists (lookup by user_id)
        $profileUser = DB::table('profile_users')->where('user_id', $user->id)->first();
        if (! $profileUser) {
            $profileUserId = (string) Str::uuid();

            // Use the username as icno if it's numeric-like, else generate a random icno
            $icno = preg_match('/^[0-9]+$/', $user->username) ? $user->username : 'IC' . substr(Str::random(8), 0, 8);

            DB::table('profile_users')->insert([
                'id' => $profileUserId,
                'user_id' => $user->id,
                'name' => $user->name ?? $user->username,
                'icno' => $icno,
                'address1' => 'Auto seeded address',
                'poskod' => 12345,
                'state' => 'AutoState',
                'age' => 30,
                'gender' => 'M',
                'user_type' => 'PEMOHON',
                'no_phone' => '0123456789',
                'email' => $user->email ?? ($user->username . '@example.com'),
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $profileUser = DB::table('profile_users')->where('id', $profileUserId)->first();
            $this->command->info("Created profile_users: {$profileUserId} (icno: {$icno})");
        } else {
            $this->command->info("profile_users already exists: {$profileUser->id}");
        }

        // 5) Ensure vessels exist for this user; if not, create a couple of vessels with randomized unique vessel_no
        $existingVessels = DB::table('vessels')->where('user_id', $user->id)->get();

        $createdVessels = [];
        if ($existingVessels->isEmpty()) {
            // We'll create 2 vessels to keep it simple
            for ($i = 0; $i < 2; $i++) {
                // Try patterns suggested: hazmanxx, klangxx, PPTT01xx as base -- combine with random 3 digits
                $bases = ['hazman', 'klang', 'PPTT01'];
                $base = $bases[array_rand($bases)];

                // Keep trying until we get a unique vessel_no
                do {
                    $suffix = rand(100, 999);
                    $candidate = strtoupper($base) . $suffix; // upper for vessel_no
                    $exists = DB::table('vessels')->where('vessel_no', $candidate)->exists();
                } while ($exists);

                $vesselId = (string) Str::uuid();

                DB::table('vessels')->insert([
                    'id' => $vesselId,
                    'user_id' => $user->id,
                    'zone' => 'AutoZone',
                    'grt' => 10.5,
                    'peralatan_utama' => $peralatan->id,
                    'vessel_no' => $candidate,
                    'license_start' => now(),
                    'license_end' => now()->addYear(),
                    'entity_id' => $entity->id,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $createdVessels[] = DB::table('vessels')->where('id', $vesselId)->first();
                $this->command->info("Created vessel: {$candidate} (id: {$vesselId})");
            }
        } else {
            foreach ($existingVessels as $v) {
                $createdVessels[] = $v;
            }
            $this->command->info('User already has ' . count($existingVessels) . ' vessels.');
        }

        // 6) Link profile_users <-> vessels in profile_user_vessel if not linked yet
        foreach ($createdVessels as $v) {
            $linkExists = DB::table('profile_user_vessel')
                ->where('profile_user_id', $profileUser->id)
                ->where('vessel_id', $v->id)
                ->exists();

            if (! $linkExists) {
                // defaults: role manager, status verified
                DB::table('profile_user_vessel')->insert([
                    'profile_user_id' => $profileUser->id,
                    'vessel_id' => $v->id,
                    'role' => 'manager',
                    'status' => 'verified',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->command->info("Linked profile_user {$profileUser->id} to vessel {$v->vessel_no}");
            } else {
                $this->command->info("Link already exists for profile_user {$profileUser->id} and vessel {$v->vessel_no}");
            }
        }

        $this->command->info('PeralatanTambahanSeedFull completed.');
    }
}
