<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Allow access if any of these are true:
        // - user is authenticated and has is_admin truthy
        // - OR user's email matches ADMIN_EMAIL (useful for dev quick-access)
        // - OR application environment is local (developer machine) and user is authenticated
        // This is a small, reversible dev-friendly fallback so the dashboard can be
        // accessed while DB migrations / seeders are being fixed. In production
        // make sure ADMIN_EMAIL is not set to a public address and APP_ENV != 'local'.

        if (!Auth::check()) {
            abort(403, 'Unauthorized');
        }

        $user = Auth::user();

        $isAdminColumn = $user->is_admin ?? false;
        $adminEmail = env('ADMIN_EMAIL');
        $isAdminByEmail = $adminEmail ? ($user->email === $adminEmail) : false;
        $isLocalDev = env('APP_ENV') === 'local';

        if ($isAdminColumn || $isAdminByEmail || $isLocalDev) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
