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

        // OBTENER EL USUARIO AUTENTICADO
        $user = Auth::user();

        // Verificar si el usuario está eliminado (soft delete)
        if ($user->trashed()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Si está suspendido Y eliminado
            if ($user->isSuspended()) {
                return redirect()->route('login')
                    ->with('error', 'Tu cuenta ha sido suspendida y eliminada. Contacta al administrador para más información.');
            }
            
        }

        // Verificar si el usuario está suspendido
        if ($user->isSuspended()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')
                ->with('error', 'Tu cuenta ha sido suspendida. Contacta al administrador.');
        }

        $request->session()->regenerate();

        // ✅ Redirigir según el rol
        if ($user->isAdmin()) {
            // ✅ Si es admin, redirigir al panel de administración
            return redirect()->route('admin.dashboard');
        }
        
        // ✅ Redirigir al checkout si viene desde allí
        $redirectTo = $request->input('redirect_to');
        $planId = $request->input('plan_id');
        
        if ($redirectTo === 'checkout' && $planId) {
            return redirect()->route('checkout', ['plan_id' => $planId]);
        }

        return redirect()->intended(route('dashboard', absolute: false));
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
