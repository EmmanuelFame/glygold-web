<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;

class AiSessionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (method_exists($request, 'hasSession') && $request->hasSession()) {
            return $next($request);
        }

        $starter = app(StartSession::class);

        return $starter->handle($request, $next);
    }
}
