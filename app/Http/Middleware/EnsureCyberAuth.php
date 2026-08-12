<?php

namespace App\Http\Middleware;

use App\Models\CyberUser;
use App\Models\CrewMember;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gate for operative-only routes. Requires a valid `cyber_user_id` in the
 * session; otherwise bounces to the authentication screen with a flash error.
 */
class EnsureCyberAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $userId = session('cyber_user_id');

        if (! $userId || ! CyberUser::whereKey($userId)->exists()) {
            session()->forget(['cyber_user_id', 'neural_imprint_id']);

            return redirect()
                ->route('home')
                ->with('error', 'Authentication required — neural imprint not found.');
        }

        // Presence: touch last_seen_at at most once per minute.
        CrewMember::where('user_id', $userId)
            ->where(function ($q) {
                $q->whereNull('last_seen_at')->orWhere('last_seen_at', '<', now()->subMinute());
            })
            ->update(['last_seen_at' => now()]);

        return $next($request);
    }
}
