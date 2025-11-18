<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
   public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();
    $request->session()->regenerate();

    $user = auth()->user();

    // ❗ Check role matches
    if ($request->role !== $user->role) {
        Auth::logout();
        return back()->withErrors([
            'role' => 'You selected the wrong role for this account.',
        ]);
    }

    // Redirect based on selected role
    return match ($user->role) {
        'tenant'   => redirect()->route('tenant.dashboard'),
        'landlord' => redirect()->route('landlord.dashboard'),
        'logistic' => redirect()->route('logistic.dashboard'),
        'admin'    => redirect()->route('admin.dashboard'),
        default    => redirect('/'),
    };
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
