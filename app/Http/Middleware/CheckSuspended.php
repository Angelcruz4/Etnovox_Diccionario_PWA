<?php
// app/Http/Middleware/CheckSuspended.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        \Illuminate\Support\Facades\Log::info('CheckSuspended ejecutándose', [
        'user_id' => Auth::id(),
        'is_suspended' => Auth::check() ? Auth::user()->isSuspended() : 'no auth'
    ]);
        // Verificar si el usuario está autenticado y suspendido
        if (Auth::check() && Auth::user()->isSuspended()) {
            // Cerrar sesión inmediatamente
            Auth::logout();
            
            // Invalidar la sesión
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Redirigir al login con mensaje
            return redirect()->route('login')
                ->with('error', 'Tu cuenta ha sido suspendida. Contacta al administrador para más información.');
        }

        return $next($request);
    }
}