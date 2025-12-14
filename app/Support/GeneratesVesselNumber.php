<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

trait GeneratesVesselNumber
{
    /**
     * Generate a vessel number based on state (full name or code).
     *
     * Examples:
     *  generateVesselNumber('Johor')  -> "JH 0001"
     *  generateVesselNumber('J')      -> "JH 0002"
     */
    public function generateVesselNumber(string $state): string
    {
        // Normalize "Johor" / "JOHOR" / "J" -> state code like "J"
        $stateCode = $this->normalizeStateToCode($state);

        // Get registration letter (second letter) based on state code
        $registrationLetter = $this->mapStateToRegistrationLetter($stateCode);

        // Next running number per state
        $next = DB::transaction(function () use ($stateCode) {
            $row = DB::table('vessel_number_sequences')
                ->where('state_code', $stateCode)
                ->lockForUpdate()
                ->first();

            if ($row) {
                $next = $row->last_number + 1;

                DB::table('vessel_number_sequences')
                    ->where('id', $row->id)
                    ->update([
                        'last_number' => $next,
                        'updated_at'  => now(),
                    ]);
            } else {
                $next = 1;

                DB::table('vessel_number_sequences')->insert([
                    'state_code'  => $stateCode,
                    'last_number' => $next,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }

            return $next;
        });

        // Format like car plate: JH 0001
        $numberPart = sprintf('%04d', $next);

        return sprintf('%s%s %s', $stateCode, $registrationLetter, $numberPart);
    }

    /**
     * Convert full state name or code into Kod Awalan Negeri (single letter).
     *
     * e.g. "Johor" -> "J", "JOHOR" -> "J", "J" -> "J"
     */
    protected function normalizeStateToCode(string $state): string
    {
        $state = trim($state);

        if ($state === '') {
            throw new InvalidArgumentException('State is required to generate vessel number.');
        }

        $upper = strtoupper($state);

        // Full name -> code
        $byName = [
            'PERLIS'          => 'R',
            'KEDAH'           => 'K',
            'PULAU PINANG'    => 'P',
            'PENANG'          => 'P',
            'PERAK'           => 'A',
            'SELANGOR'        => 'B',
            'NEGERI SEMBILAN' => 'N',
            'MELAKA'          => 'M',
            'MALACCA'         => 'M',
            'JOHOR'           => 'J',
            'PAHANG'          => 'C',
            'TERENGGANU'      => 'T',
            'KELANTAN'        => 'D',
            'SABAH'           => 'S',
            'SARAWAK'         => 'Q',
            'W.P. LABUAN'     => 'L',
            'LABUAN'          => 'L',
        ];

        if (isset($byName[$upper])) {
            return $byName[$upper];
        }

        // Already a code (R,K,P,A,B,N,M,J,C,T,D,S,Q,L)
        $validCodes = ['R','K','P','A','B','N','M','J','C','T','D','S','Q','L'];

        if (in_array($upper, $validCodes, true)) {
            return $upper;
        }

        throw new InvalidArgumentException("Unknown state: {$state}");
    }

    /**
     * Map Kod Awalan Negeri -> Kod Pendaftaran (second letter).
     *
     * Negeri Pendaftaran  | Kod Awalan | Kod Pendaftaran
     * Perlis              | R          | A
     * Kedah               | K          | B
     * Pulau Pinang        | P          | C
     * Perak               | A          | D
     * Selangor            | B          | E
     * Negeri Sembilan     | N          | F
     * Melaka              | M          | G
     * Johor               | J          | H
     * Pahang              | C          | I
     * Terengganu          | T          | J
     * Kelantan            | D          | K
     * Sabah               | S          | L
     * Sarawak             | Q          | M
     * W.P. Labuan         | L          | N
     */
    protected function mapStateToRegistrationLetter(string $stateCode): string
    {
        $map = [
            'R' => 'A', // Perlis
            'K' => 'B', // Kedah
            'P' => 'C', // Pulau Pinang
            'A' => 'D', // Perak
            'B' => 'E', // Selangor
            'N' => 'F', // Negeri Sembilan
            'M' => 'G', // Melaka
            'J' => 'H', // Johor
            'C' => 'I', // Pahang
            'T' => 'J', // Terengganu
            'D' => 'K', // Kelantan
            'S' => 'L', // Sabah
            'Q' => 'M', // Sarawak
            'L' => 'N', // W.P. Labuan
        ];

        return $map[$stateCode] ?? 'A';
    }
}
