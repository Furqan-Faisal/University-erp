<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureApplicantAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth('applicant')->check()) {
            return redirect()
                ->route('applicant.login')
                ->with('info', 'Please log in or create an account to continue your application.');
        }

        return $next($request);
    }
}
