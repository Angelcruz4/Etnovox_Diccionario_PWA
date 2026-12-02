<?php
// app/Http/Controllers/PayPalController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PayPalService;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PayPalController extends Controller
{
    protected $paypalService;

    public function __construct(PayPalService $paypalService)
    {
        $this->paypalService = $paypalService;
    }

    /**
     * Crear un pago en PayPal (order)
     */
    public function createPayment(Request $request)
    {
        try {
            $user = Auth::user();

            if ($user->isSuspended()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Tu cuenta está suspendida.'
                ], 403);
            }

            $plan = Plan::findOrFail($request->plan_id);

            if (!$plan->is_active || $plan->slug === 'freemium' || $plan->price == 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Este plan no está disponible.'
                ], 400);
            }

            // ✅ VERIFICAR SI EL USUARIO YA TIENE UNA SUSCRIPCIÓN ACTIVA CON EL MISMO PLAN
            $hasActiveSubscription = $user->hasActiveSubscription();
            $currentSubscription = $user->subscription;

            // ✅ SI YA TIENE EL MISMO PLAN, NO PERMITIR CONTRATARLO NUEVAMENTE
            if ($hasActiveSubscription && $currentSubscription && $currentSubscription->plan_id === $plan->id) {
                return response()->json([
                    'success' => false,
                    'error' => 'Ya tienes una suscripción activa a este plan. No puedes contratar el mismo plan nuevamente.',
                    'already_subscribed' => true,
                    'plan_name' => $plan->name,
                    'expires_at' => $currentSubscription->expires_at ? $currentSubscription->expires_at->format('d/m/Y') : null
                ], 400);
            }

            // ✅ Si tiene suscripción activa, preparar mensaje de confirmación
            if ($hasActiveSubscription && $currentSubscription) {
                // ✅ Guardar en sesión que vamos a reemplazar la suscripción
                session(['replace_subscription' => true]);
                session(['old_subscription_id' => $currentSubscription->id]);
                session(['old_plan_name' => $currentSubscription->plan->name]);
                session(['new_plan_name' => $plan->name]);
            }

            // ✅ Crear orden en PayPal
            $result = $this->paypalService->createOrder(
                $plan,
                $user,
                route('paypal.payment.success'),
                route('paypal.cancel')
            );

            // ✅ Crear transacción pendiente
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'subscription_id' => null, // Se asignará después del pago
                'transaction_id' => 'ORDER_' . $result['order_id'],
                'amount' => $plan->price,
                'currency' => 'MXN',
                'status' => 'pending',
                'payment_method' => 'paypal',
                'payment_type' => 'one_time',
                'description' => 'Pago único por ' . $plan->name,
                'metadata' => [
                    'plan_id' => $plan->id,
                    'order_id' => $result['order_id'],
                    'replace_subscription' => $hasActiveSubscription // ✅ Marcar si reemplaza
                ]
            ]);

            return response()->json([
                'success' => true,
                'approval_link' => $result['approval_link'],
                'order_id' => $result['order_id'],
                'has_active_subscription' => $hasActiveSubscription // ✅ Indicar si tiene suscripción activa
            ]);

        } catch (\Exception $e) {
            Log::error('Error creando pago PayPal', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Error al crear el pago: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Éxito en el pago (callback de PayPal)
     */
    public function paymentSuccess(Request $request)
    {
        $orderId = $request->query('token');

        Log::info('Callback de éxito de PayPal', [
            'order_id' => $orderId,
            'user_id' => Auth::id()
        ]);

        if (!$orderId) {
            return redirect()->route('checkout')
                ->with('error', 'No se recibió el ID de la orden.');
        }

        try {
            // ✅ Capturar el pago en PayPal
            $captureResult = $this->paypalService->captureOrder($orderId);

            Log::info('Resultado de captura', ['capture' => $captureResult]);

            // ✅ Buscar transacción
            $transaction = Transaction::where('transaction_id', 'ORDER_' . $orderId)->first();

            if (!$transaction) {
                return redirect()->route('checkout')
                    ->with('error', 'Transacción no encontrada.');
            }

            // ✅ Verificar que el pago fue aprobado
            if (isset($captureResult['status']) && $captureResult['status'] === 'COMPLETED') {
                // ✅ Actualizar transacción
                $transaction->update([
                    'status' => 'approved',
                    'paypal_payment_id' => $captureResult['id'] ?? $captureResult['purchase_units'][0]['payments']['captures'][0]['id'] ?? null,
                    'paid_at' => now(),
                    'payment_type' => 'one_time',
                    'metadata' => array_merge($transaction->metadata ?? [], [
                        'paypal_capture' => $captureResult
                    ])
                ]);

                Log::info('Transacción actualizada', [
                    'transaction_id' => $transaction->id,
                    'paypal_payment_id' => $transaction->paypal_payment_id
                ]);

                // ✅ Obtener el plan
                $planId = $transaction->metadata['plan_id'] ?? null;
                $plan = Plan::find($planId);

                if (!$plan) {
                    return redirect()->route('checkout')
                        ->with('error', 'Plan no encontrado.');
                }

                // ✅ VERIFICAR SI TIENE SUSCRIPCIÓN ACTIVA PARA REEMPLAZAR
                $user = Auth::user();
                $oldSubscription = $user->subscription;

                if ($oldSubscription && $oldSubscription->status === 'active' && $oldSubscription->plan_id === $plan->id) {
                    // ❌ NO DEBERÍA PASAR, PERO SI PASA, LO MANEJAMOS
                    Log::warning('Usuario intentó contratar el mismo plan desde el callback', [
                        'user_id' => $user->id,
                        'plan_id' => $plan->id
                    ]);

                    // Cancelar la transacción y redirigir con error
                    $transaction->update(['status' => 'refunded']);
                    
                    return redirect()->route('checkout')
                        ->with('error', 'Ya tienes una suscripción activa a este plan. No puedes contratar el mismo plan nuevamente.');
                }

                // ✅ Si tiene suscripción activa, CANCELARLA
                if ($oldSubscription && $oldSubscription->status === 'active') {
                    Log::info('Cancelando suscripción anterior', [
                        'old_subscription_id' => $oldSubscription->id,
                        'old_plan' => $oldSubscription->plan->name,
                        'new_plan' => $plan->name
                    ]);

                    // ✅ Cancelar en PayPal (si tiene ID)
                    if ($oldSubscription->paypal_subscription_id) {
                        try {
                            $this->paypalService->cancelSubscription(
                                $oldSubscription->paypal_subscription_id,
                                'Reemplazada por nueva suscripción a ' . $plan->name
                            );
                        } catch (\Exception $e) {
                            Log::warning('Error cancelando suscripción anterior en PayPal', [
                                'error' => $e->getMessage()
                            ]);
                            // Continuamos aunque falle, la BD ya está actualizada
                        }
                    }

                    // ✅ Cancelar en BD
                    $oldSubscription->cancel();
                }

                // ✅ Crear suscripción (simulación de suscripción por el período comprado)
                $subscription = Subscription::create([
                    'user_id' => Auth::id(),
                    'plan_id' => $plan->id,
                    'status' => 'active',
                    'starts_at' => now(),
                    'expires_at' => now()->addMonth(), // 1 mes de acceso
                    'paypal_order_id' => $orderId,
                    'metadata' => [
                        'payment_type' => 'one_time',
                        'order_id' => $orderId,
                        'paypal_payment_id' => $transaction->paypal_payment_id,
                        'replaced_subscription' => $oldSubscription ? $oldSubscription->id : null
                    ]
                ]);

                // ✅ Asignar suscripción a la transacción
                $transaction->update(['subscription_id' => $subscription->id]);

                // ✅ Activar suscripción (actualiza límites)
                $subscription->activate();

                // ✅ Redirigir a la vista de éxito
                return redirect()->route('payment.success.clean')
                    ->with('success', '¡Pago completado exitosamente!')
                    ->with('subscription_data', [
                        'plan_name' => $plan->name,
                        'plan_price' => $plan->price,
                        'plan_description' => $plan->description,
                        'voice_limit' => $plan->voice_limit,
                        'text_limit' => $plan->text_limit,
                        'expires_at' => $subscription->expires_at,
                        'is_unlimited' => $plan->isUnlimited(),
                        'replaced_plan' => $oldSubscription ? $oldSubscription->plan->name : null // ✅ Mostrar qué plan se reemplazó
                    ]);
            }

            // Si no fue completado, redirigir a pendiente
            return redirect()->route('payment.pending.clean')
                ->with('info', 'Tu pago está siendo procesado.');

        } catch (\Exception $e) {
            Log::error('Error procesando pago exitoso', [
                'error' => $e->getMessage(),
                'order_id' => $orderId
            ]);

            return redirect()->route('checkout')
                ->with('error', 'Hubo un problema al procesar tu pago. Por favor, contacta a soporte.');
        }
    }

    /**
     * Manejar la cancelación de PayPal (callback de cancelación)
     */
    public function cancel(Request $request)
    {
        // ✅ Limpiar sesión si se canceló
        session()->forget(['replace_subscription', 'old_subscription_id', 'old_plan_name', 'new_plan_name']);

        Log::info('Pago cancelado por el usuario en PayPal', [
            'user_id' => Auth::id(),
            'order_id' => $request->query('token'),
            'ip' => $request->ip()
        ]);
        
        return redirect()->route('payment.failure.clean')
            ->with('error', 'Cancelaste el proceso de pago. Si fue un error, intenta nuevamente.');
    }
}