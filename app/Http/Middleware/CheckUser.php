<?php
// app/Http/Middleware/CheckUser.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Si es admin, NO puede acceder a rutas de usuario
        if (Auth::user()->isAdmin()) {
            abort(403, 'Los administradores no pueden acceder a esta sección.');
        }

        return $next($request);
    }
}