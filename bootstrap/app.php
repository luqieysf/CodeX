<?php

use App\Http\Middleware\RequireTeam;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', channels: __DIR__.'/../routes/channels.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['team' => RequireTeam::class]);
        $middleware->web(append: [SecurityHeaders::class]);
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // A refused form goes back to its page with the reason, instead of to an error page.
        $exceptions->render(function (HttpExceptionInterface $error, Request $request) {
            if ($request->isMethod('GET') || $request->expectsJson() || ! in_array($error->getStatusCode(), [403, 409, 422, 429], true)) {
                return null;
            }

            return back()->withInput($request->except(['password', 'password_confirmation', 'current_password']))
                ->with('error', $error->getStatusCode() === 429 ? 'Too many tries. Wait a minute, then try again.' : ($error->getMessage() ?: 'You cannot do this.'));
        });
    })
    ->create();
