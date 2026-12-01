<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->isAuthor(), 403);

        return $next($request);
    }
}
