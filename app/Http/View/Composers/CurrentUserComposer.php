<?php

namespace App\Http\View\Composers;

use App\Models\CyberUser;
use Illuminate\View\View;

/**
 * Shares the authenticated CyberUser (or null) with every view as $currentUser,
 * with a computed `access_level`. Removes the need for controllers to re-resolve
 * the session user for the nav / user chip.
 */
class CurrentUserComposer
{
    /** Role → clearance level shown in the user chip. */
    public const ACCESS_LEVELS = [
        'leader'     => 'ALPHA',
        'hacker'     => 'BETA',
        'strategist' => 'GAMMA',
        'enforcer'   => 'DELTA',
        'scout'      => 'EPSILON',
        'fixer'      => 'ZETA',
        'unassigned' => 'OMEGA',
    ];

    public function compose(View $view): void
    {
        $view->with('currentUser', $this->resolveUser());
    }

    private function resolveUser(): ?CyberUser
    {
        $userId = session('cyber_user_id');
        if (! $userId) {
            return null;
        }

        $user = CyberUser::with('crewMember.team')->find($userId);
        if (! $user) {
            return null;
        }

        $role = $user->crewMember?->role ?? 'unassigned';
        $user->access_level = self::ACCESS_LEVELS[$role] ?? 'OMEGA';

        return $user;
    }
}
