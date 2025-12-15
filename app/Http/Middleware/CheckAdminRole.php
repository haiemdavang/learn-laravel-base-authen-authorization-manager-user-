<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $user = Auth::user();

        $hasAdminAccess = $user->role->permissions()
            ->where('name', 'ADMIN_PAGE_ACCESS')
            ->wherePivot('active', true)
            ->exists();

        if (!$hasAdminAccess) {
            return redirect()->route('staff.units.index')
                ->with('info', 'You do not have access to the admin area.');
        }

        return $next($request);
    }
}
