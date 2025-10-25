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

    public static function getRoleConfig($roleCode)
    {
        return self::ROLES[$roleCode] ?? null;
    }

    public static function getUserRoleCode($user)
    {
        // Map user roles to workflow role codes with flexible name matching
        // Check for all possible variations of role names in database

        // FAD role variations
        $fadRoles = ['FAD', 'FA(D)', 'FA (D)', 'FAD(D)', 'FA Daerah'];
        foreach ($fadRoles as $role) {
            if ($user->hasRole($role)) {
                return 'FAD';
            }
        }

        // KDP role variations
        $kdpRoles = ['KDP', 'Ketua Daerah Perikanan', 'KDP(D)', 'KD(P)'];
        foreach ($kdpRoles as $role) {
            if ($user->hasRole($role)) {
                return 'KDP';
            }
        }

        // FAN role variations
        $fanRoles = ['FAN', 'Fisheries Advisory Network', 'FA(N)', 'FA (N)'];
        foreach ($fanRoles as $role) {
            if ($user->hasRole($role)) {
                return 'FAN';
            }
        }

        // KCSPTN role variations
        $kcsptnRoles = ['KCSPTN', 'Ketua Cawangan Sistem Perikanan Tangkap Negara', 'KCSPT(N)'];
        foreach ($kcsptnRoles as $role) {
            if ($user->hasRole($role)) {
                return 'KCSPTN';
            }
        }

        // PPN role variations
        $ppnRoles = ['PPN', 'PENGARAH PERIKANAN NEGERI'];
        foreach ($ppnRoles as $role) {
            if ($user->hasRole($role)) {
                return 'PPN';
            }
        }

        return null;
    }
}
