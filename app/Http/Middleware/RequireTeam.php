<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireTeam
{
    public function handle(Request $request, Closure $next)
    {
        return $request->user()->team_id ? $next($request) : redirect()->route('join');
    }
}
