<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetRolePrefix
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $activeRole = session('active_role');

        if ($activeRole) {
            $roleParam = $request->route('role');

            // Prevent users from accessing other roles' dashboards/modules
            if ($roleParam && strtolower($roleParam) !== strtolower($activeRole)) {
                return redirect()->route('dashboard', ['role' => strtolower($activeRole)]);
            }

            // Automatically inject {role} into all URL generation
            URL::defaults(['role' => strtolower($activeRole)]);

            // Forget the role parameter so it isn't injected into controller methods as the first argument
            if ($request->route()) {
                $request->route()->forgetParameter('role');
            }
        }

        return $next($request);
    }
}
