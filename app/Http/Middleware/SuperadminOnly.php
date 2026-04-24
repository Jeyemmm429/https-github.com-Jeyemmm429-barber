<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperadminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isSuperadmin()) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
