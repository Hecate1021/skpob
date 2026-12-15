<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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

    $intended = $request->session()->pull('url.intended');

    // Admin always goes to the admin dashboard, unless they asked for an admin page
    if ($request->user()->isAdmin()) {
        if ($intended && str_starts_with($intended, url('/admin'))) {
            return redirect()->to($intended);
        }

        return redirect()->route('admin.dashboard');
    }

    // Regular youth goes to the user dashboard, unless they asked for a user page
    if ($intended && ! str_starts_with($intended, url('/admin'))) {
        return redirect()->to($intended);
    }

    return redirect()->route('dashboard');
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
