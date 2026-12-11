<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response
    {
        $userRoles = session('user_roles', []);

        // Agar user ke paas allowed roles mein se koi bhi role hai, to allow karo
        if (count(array_intersect($allowedRoles, $userRoles)) > 0) {
            return $next($request);
        }

        abort(403, 'You do not have access to this page.');
    }
}