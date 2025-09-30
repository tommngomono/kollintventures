<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access this area.');
        }

        $user = auth()->user();
        
        // Only allow the specific super admin email
        if ($user->email !== 'admin@kollintventures.com' || !in_array($user->role, ['admin', 'super_admin'])) {
            abort(403, 'Access denied. Super Admin privileges required.');
        }

        return $next($request);
    }
}
