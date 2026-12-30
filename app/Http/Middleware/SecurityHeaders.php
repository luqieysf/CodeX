<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'same-origin');

        // Error pages while developing need their own scripts, and so does "npm run dev".
        $isPage = str_contains((string) $response->headers->get('Content-Type'), 'text/html');
        if ($isPage && ! $response->isServerError() && ! file_exists(public_path('hot'))) {
            $live = $request->getHost().':'.(config('codex.live_port') ?: $request->getPort());
            $response->headers->set('Content-Security-Policy',
                "default-src 'self'; connect-src 'self' ws://{$live} wss://{$live}; img-src 'self' data:; font-src 'self' data:; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
        }

        return $response;
    }
}
