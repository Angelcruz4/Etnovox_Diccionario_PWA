<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Mostrar método de pago
     */
    // public function metodoPago()
    // {
    //     try {
    //         $user = Auth::user();
            
    //         if (!$user) {
    //             return redirect()->route('login');
    //         }

    //         if ($user->isSuspended()) {
    //             return redirect()->route('admin_cuenta')
    //                 ->with('error', 'Tu cuenta está suspendida. Contacta al administrador.');
    //         }
            
    //         $planPro = Plan::where('slug', 'pro')->first();
    //         $currentPlan = $user->getPlanAttribute();
    //         $transactions = $user->transactions()->latest()->take(10)->get();
            
    //         return view('payment.metodo', compact('user', 'planPro', 'currentPlan', 'transactions'));
            
    //     } catch (\Exception $e) {
    //         Log::error('Error en metodoPago: ' . $e->getMessage());
    //         return redirect()->route('admin_cuenta')->with('error', 'Error al cargar método de pago');
    //     }
    // }

    /**
     * Mostrar historial de pagos
     */
    public function historial()
    {
        $user = Auth::user();
        $transactions = $user->transactions()
            ->with('subscription.plan')
            ->latest()
            ->paginate(20);
        
        return view('payment.historial', compact('transactions', 'user'));
    }

    /**
     * Fallo en el pago
     */
    public function failure(Request $request)
    {
        // ✅ Registrar en logs sin exponer datos sensibles en la URL
        Log::error('Pago fallido', [
            'user_id' => Auth::id(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);
        
        // ✅ Redirigir a la vista limpia
        return redirect()->route('payment.failure.clean')
            ->with('error', 'Hubo un problema con tu pago. Por favor, intenta nuevamente.');
    }

    /**
     * Pago pendiente
     */
    public function pending(Request $request)
    {
        return view('payment.pending', [
            'message' => 'Tu pago está siendo procesado. Te notificaremos cuando se complete.'
        ]);
    }

    /**
     * Éxito en el pago
     */
    public function success(Request $request)
    {
        return view('payment.success', [
            'message' => '¡Pago completado exitosamente!'
        ]);
    }

    /**
     * Cancelar suscripción (usuario normal)
     */
    public function cancelSubscription(Request $request)
    {
        try {
            $user = Auth::user();
            $subscription = $user->subscription;

            if (!$subscription) {
                return redirect()->route('admin_suscripcion')
                    ->with('error', 'No tienes una suscripción activa.');
            }

            // ✅ Cancelar en PayPal (si tiene ID)
            if ($subscription->paypal_subscription_id) {
                $paypalService = new \App\Services\PayPalService();
                $paypalService->cancelSubscription(
                    $subscription->paypal_subscription_id,
                    'Cancelado por el usuario desde la aplicación'
                );
            }

            // ✅ Cancelar en nuestra BD
            $subscription->cancel();

            return redirect()->route('admin_suscripcion')
                ->with('success', 'Suscripción cancelada exitosamente. Ahora estás en el plan gratuito.');

        } catch (\Exception $e) {
            Log::error('Error cancelando suscripción', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return redirect()->route('admin_suscripcion')
                ->with('error', 'Error al cancelar la suscripción: ' . $e->getMessage());
        }
    }
}