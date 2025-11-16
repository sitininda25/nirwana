<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\LoginHistory;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Record last login time for the authenticated user so it shows in Management Admin
        $user = $request->user();
        if ($user) {
            $user->last_login_at = now();
            // best-effort save, ignore failure so it doesn't block login
            try {
                $user->save();

                // create a login history entry (best-effort)
                try {
                    LoginHistory::create([
                        'user_id' => $user->id,
                        'email' => $user->email,
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'event_type' => 'login',
                    ]);
                } catch (\Exception $e) {
                    // ignore history write failures
                }
            } catch (\Exception $e) {
                // swallow exception; logging could be added if desired
            }
        }

        // If the authenticated user is an admin, send to the admin dashboard.
        // Important: do NOT allow non-admin users to be redirected to a previously intended
        // admin-only URL (for example if they tried to access /dashboard before login).
        $user = $request->user();
        if ($user && ($user->is_admin ?? false)) {
            // admin: respect intended destination, default to dashboard
            return redirect()->intended(route('dashboard', absolute: false));
        }

        // Non-admin: ignore any intended admin-only URL and send to public home
        // This avoids the situation where a non-admin is redirected to /dashboard and gets 403.
        return redirect()->route('home');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // After logout, redirect to the public homepage instead of the login page
        return redirect()->route('home');
    }
}
