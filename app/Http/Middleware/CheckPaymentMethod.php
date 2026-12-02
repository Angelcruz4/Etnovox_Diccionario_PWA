<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPaymentMethod
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Si el usuario ya tiene suscripción Pro activa, redirigir a cuenta
        if ($user->hasActiveSubscription()) {
            return redirect()->route('admin_cuenta')
                ->with('info', 'Ya tienes una suscripción Pro activa.');
        }

        // Verificar que el plan existe y está activo
        $planId = $request->input('plan_id') ?? $request->route('plan_id');
        
        if ($planId) {
            $plan = \App\Models\Plan::find($planId);
            
            if (!$plan || !$plan->is_active) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => 'El plan seleccionado no está disponible'
                    ], 400);
                }
                
                return redirect()->route('payment.method')
                    ->with('error', 'El plan seleccionado no está disponible.');
            }
        }

        return $next($request);
    }
}