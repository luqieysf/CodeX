<?php

namespace Database\Seeders;

use App\Models\CyberUser;
use App\Models\CrewMember;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Idempotent demo data: one team of operatives with known passkeys so the
 * upgraded auth + modules can be exercised immediately.
 *
 * Login with handle / passkey — e.g.  v / password
 */
class CyberSeeder extends Seeder
{
    private const DEFAULT_SKILLS = [
        'leader'     => ['Command', 'Strategy', 'Diplomacy'],
        'hacker'     => ['Coding', 'System', 'Encryption'],
        'strategist' => ['Planning', 'Analysis', 'Tactics'],
        'enforcer'   => ['Combat', 'Security', 'Intimidation'],
    ];

    public function run(): void
    {
        $leader = $this->operative('V', 'v', 'password');

        $team = Team::firstOrCreate(
            ['tag' => 'RUN'],
            ['name' => 'Neon Runners', 'motto' => 'Ghost in, ghost out.', 'status' => 'active', 'leader_id' => $leader->id]
        );

        $roster = [
            [$leader, 'leader'],
            [$this->operative('Trinity', 'trinity', 'password'), 'hacker'],
            [$this->operative('Morpheus', 'morpheus', 'password'), 'strategist'],
            [$this->operative('Dozer', 'dozer', 'password'), 'enforcer'],
        ];

        foreach ($roster as [$user, $role]) {
            CrewMember::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'team_id' => $team->id,
                    'role' => $role,
                    'status' => 'active',
                    'skills' => self::DEFAULT_SKILLS[$role] ?? [],
                    'joined_at' => now(),
                ]
            );
        }
    }

    private function operative(string $realName, string $handle, string $passkey): CyberUser
    {
        return CyberUser::firstOrCreate(
            ['cyber_nickname' => $handle],
            ['real_name' => $realName, 'password' => Hash::make($passkey)]
        );
    }
}
