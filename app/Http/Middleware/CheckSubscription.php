<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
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
        
        // Si el usuario tiene suscripción activa, permitir todo
        if ($user->hasActiveSubscription()) {
            return $next($request);
        }

        // Verificar límites para freemium
        $type = $request->input('translation_type', 'text');
        
        if (!$user->canTranslate($type)) {
            // Si es una petición API
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Has alcanzado el límite de traducciones. Suscríbete al plan Pro para continuar.',
                    'limit_reached' => true,
                    'type' => $type,
                    'limits' => [
                        'voice' => [
                            'used' => $user->getTranslationUsage('voice')->used ?? 0,
                            'limit' => $user->getTranslationUsage('voice')->limit ?? 0
                        ],
                        'text' => [
                            'used' => $user->getTranslationUsage('text')->used ?? 0,
                            'limit' => $user->getTranslationUsage('text')->limit ?? 0
                        ]
                    ]
                ], 403);
            }

            // Si es una petición web
            return redirect()->route('payment.method')
                ->with('error', 'Has alcanzado el límite de traducciones. Suscríbete al plan Pro para continuar.');
        }

        return $next($request);
    }
}