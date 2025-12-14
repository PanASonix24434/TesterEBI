<?php

namespace App\Config;

class PeralatanTambahanRoles
{
    public const ROLES = [
        'FAD' => [
            'name' => 'FA(D)',
            'code' => 'FAD',
            'sequence' => 1,
            'actions' => [
                'lengkap' => 'Lengkap',
                'tidak_lengkap' => 'Tidak Lengkap',
            ],
            'next_stage' => 'KDP',
            'reject_stage' => null, // Returns to user
        ],
        'KDP' => [
            'name' => 'KDP',
            'code' => 'KDP',
            'sequence' => 2,
            'actions' => [
                'diluluskan' => 'Diluluskan',
                'tidak_diluluskan' => 'Tidak Diluluskan',
                'tidak_lengkap' => 'Tidak Lengkap',
            ],
            'next_stage' => null, // End of workflow if approved
            'reject_stage' => null, // Returns to user if tidak_lengkap
        ],
        // Rayuan workflow roles
        'FAN' => [
            'name' => 'FAN',
            'code' => 'FAN',
            'sequence' => 3,
            'actions' => [
                'sokong' => 'Sokong Rayuan',
                'tidak_sokong' => 'Tidak Sokong Rayuan',
                'tidak_lengkap' => 'Perlu Kemaskini',
            ],
            'next_stage' => 'KCSPTN',
            'reject_stage' => null, // Returns to user
        ],
        'KCSPTN' => [
            'name' => 'KCSPTN',
            'code' => 'KCSPTN',
            'sequence' => 4,
            'actions' => [
                'sokong' => 'Sokong Rayuan',
                'tidak_sokong' => 'Tidak Sokong Rayuan',
                'tidak_lengkap' => 'Perlu Kemaskini',
            ],
            'next_stage' => 'PPN',
            'reject_stage' => null, // Returns to user
        ],
        'PPN' => [
            'name' => 'PPN',
            'code' => 'PPN',
            'sequence' => 5,
            'actions' => [
                'diluluskan' => 'Lulus Rayuan',
                'ditolak' => 'Tolak Rayuan',
                'tidak_lengkap' => 'Perlu Kemaskini',
            ],
            'next_stage' => null, // End of rayuan workflow
            'reject_stage' => null, // Returns to user if tidak_lengkap
        ],
    ];

    /**
     * Known role name variations mapped to workflow codes.
     *
     * @var array<string, array<int, string>>
     */
    private const ROLE_VARIANTS = [
        'FAD' => ['FAD', 'FA(D)', 'FA (D)', 'FAD(D)', 'FA Daerah'],
        'KDP' => ['KDP', 'Ketua Daerah Perikanan', 'KDP(D)', 'KD(P)'],
        'FAN' => ['FAN', 'Fisheries Advisory Network', 'FA(N)', 'FA (N)'],
        'KCSPTN' => ['KCSPTN', 'Ketua Cawangan Sistem Perikanan Tangkap Negara', 'KCSPT(N)'],
        'PPN' => ['PPN', 'PENGARAH PERIKANAN NEGERI'],
    ];

    public static function getRoleConfig($roleCode)
    {
        return self::ROLES[$roleCode] ?? null;
    }

    public static function getUserRoleCode($user)
    {
        $codes = self::getUserRoleCodes($user);

        return $codes[0] ?? null;
    }

    /**
     * Return all workflow role codes matched to the given user.
     *
     * @param  \App\Models\User|\Illuminate\Contracts\Auth\Authenticatable|null  $user
     * @return array<int, string>
     */
    public static function getUserRoleCodes($user): array
    {
        if (! $user) {
            return [];
        }

        $matchedCodes = [];

        foreach (self::ROLE_VARIANTS as $code => $variants) {
            foreach ($variants as $roleName) {
                if ($user->hasRole($roleName)) {
                    $matchedCodes[] = $code;
                    break;
                }
            }
        }

        return array_values(array_unique($matchedCodes));
    }

    /**
     * Check if a user possesses a specific workflow role code.
     */
    public static function userHasRoleCode($user, string $roleCode): bool
    {
        return in_array($roleCode, self::getUserRoleCodes($user), true);
    }

    /**
     * Map workflow role codes to their configured display names.
     *
     * @param  array<int, string>  $codes
     * @return array<int, string>
     */
    public static function mapCodesToNames(array $codes): array
    {
        $names = [];

        foreach ($codes as $code) {
            $name = self::ROLES[$code]['name'] ?? null;
            if ($name) {
                $names[] = $name;
            }
        }

        return $names;
    }

    /**
     * Get all known role name variants keyed by workflow code.
     *
     * @return array<string, array<int, string>>
     */
    public static function getRoleNameVariants(): array
    {
        return self::ROLE_VARIANTS;
    }
}

