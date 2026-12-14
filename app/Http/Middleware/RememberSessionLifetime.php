<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\SessionGuard;
use Illuminate\Http\Request;

class RememberSessionLifetime
{
    public function handle(Request $request, Closure $next)
    {
        $recaller = 'remember_web_'.sha1(SessionGuard::class);

        if ($request->cookies->has($recaller)) {
            config(['session.lifetime' => config('session.remember_lifetime')]);
        }

        return $next($request);
    }
}
