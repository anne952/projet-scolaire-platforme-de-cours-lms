<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string|null  ...$guards
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            $guard = $guard ?: null;

            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                return $user?->role === 'admin'
                    ? redirect()->route('admin.dashboard')
                    : redirect()->route('student.dashboard');
            }
        }

        return $next($request);
    }
}
