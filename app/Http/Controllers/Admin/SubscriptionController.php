<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Plan;

class SubscriptionController extends Controller
{
    protected $paypalService;

    public function __construct(PayPalService $paypalService)
    {
        $this->paypalService = $paypalService;
    }

    /**
     * Mostrar lista de suscripciones
     */
    public function index(Request $request)
    {
        $query = Subscription::with([
            'user' => function($query) {
                $query->withTrashed(); // ✅ Incluir usuarios eliminados
            },
            'plan' => function($query) {
                $query->withTrashed(); // ✅ Incluir planes eliminados
            },
            'transactions'
        ]);
        
        // Filtrar por estado
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        // Buscar por usuario o email
        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->withTrashed() // ✅ Incluir eliminados en la búsqueda
                  ->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        // Filtro por plan (a través de la suscripción) - INCLUYENDO ELIMINADOS
        if ($request->plan_id) {
            $query->whereHas('plan', function($q) use ($request) {
                $q->withTrashed() // ✅ Incluir planes eliminados
                  ->where('id', $request->plan_id);
            });
        }

        //  Filtro por fecha desde
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        //  Filtro por fecha hasta
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $subscriptions = $query->latest()->paginate(20);

        // SOLO planes de pago (excluir Freemium y planes inactivos)
        $planes = Plan::withTrashed() // ✅ Incluir planes eliminados
            ->where('is_active', true)
            ->where('price', '>', 0)
            ->get();
        
        return view('admin.suscripciones.index', compact('subscriptions', 'planes'));
    }

    public function exportPDF(Request $request)
    {
        $query = Subscription::with([
            'user' => function($query) {
                $query->withTrashed();
            },
            'plan' => function($query) {
                $query->withTrashed();
            },
            'transactions'
        ]);
        
        // Aplicar los mismos filtros que en el index
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->withTrashed()
                  ->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->plan_id) {
            $query->whereHas('plan', function($q) use ($request) {
                $q->withTrashed()
                  ->where('id', $request->plan_id);
            });
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $subscriptions = $query->latest()->get();
        
        // ✅ Obtener planes para el PDF (si necesitas mostrar nombres de filtros)
        $planes = Plan::withTrashed()
            ->where('is_active', true)
            ->where('price', '>', 0)
            ->get();
        
        // ✅ Obtener filtros para mostrar en el PDF
        $filtros = [
            'search' => $request->search,
            'status' => $request->status,
            'plan_id' => $request->plan_id,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
        ];
        
        $planNombre = null;
        if ($request->plan_id) {
            $plan = Plan::withTrashed()->find($request->plan_id); // ✅ Incluir eliminados
            $planNombre = $plan ? $plan->name : null;
        }
        
        // ✅ Calcular totales
        $totalSuscripciones = $subscriptions->count();
        $totalActivas = $subscriptions->where('status', 'active')->count();
        $totalCanceladas = $subscriptions->where('status', 'cancelled')->count();
        $totalPendientes = $subscriptions->where('status', 'pending')->count();
        $totalVencidas = $subscriptions->where('status', 'past_due')->count();
        
        $data = [
            'subscriptions' => $subscriptions,
            'filtros' => $filtros,
            'planNombre' => $planNombre,
            'totalSuscripciones' => $totalSuscripciones,
            'totalActivas' => $totalActivas,
            'totalCanceladas' => $totalCanceladas,
            'totalPendientes' => $totalPendientes,
            'totalVencidas' => $totalVencidas,
            'fechaGeneracion' => now()->format('d/m/Y H:i:s'),
        ];
        
        $pdf = \PDF::loadView('admin.suscripciones.pdf', $data);
        $pdf->setPaper('a4', 'landscape');

        // ✅ FORZAR LA FUENTE PARA QUE SEA IGUAL
        $pdf->setOptions([
            'defaultFont' => 'Helvetica',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);
        
        return $pdf->stream('suscripciones_' . now()->format('Y-m-d_H-i') . '.pdf');

    }

    /**
     * Sincronizar una suscripción con PayPal
     */
    public function syncWithPayPal($id)
    {
        $subscription = Subscription::findOrFail($id);
        
        // Verificar que tiene ID de PayPal
        if (!$subscription->paypal_subscription_id) {
            return redirect()->back()->with('error', 'Esta suscripción no tiene un ID de PayPal asociado.');
        }

        try {
            // Obtener estado desde PayPal
            $paypalStatus = $this->paypalService->getSubscriptionStatus($subscription->paypal_subscription_id);
            
            if (!$paypalStatus) {
                return redirect()->back()->with('error', 'No se pudo obtener el estado de la suscripción desde PayPal.');
            }

            // Mapear estado de PayPal a nuestro sistema
            $newStatus = $this->mapPayPalStatus($paypalStatus['status'] ?? 'unknown');
            
            // Actualizar si cambió
            if ($newStatus !== $subscription->status) {
                if ($newStatus === 'active' && $subscription->status !== 'active') {
                    $subscription->activate();
                } elseif ($newStatus === 'cancelled' && $subscription->status !== 'cancelled') {
                    $subscription->cancel();
                } else {
                    $subscription->status = $newStatus;
                    $subscription->save();
                }
                
                return redirect()->back()->with('success', 'Suscripción sincronizada exitosamente. Nuevo estado: ' . ucfirst($newStatus));
            }
            
            return redirect()->back()->with('info', 'La suscripción ya está sincronizada. Estado actual: ' . ucfirst($subscription->status));
            
        } catch (\Exception $e) {
            Log::error('Error sincronizando suscripción con PayPal', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Error al sincronizar: ' . $e->getMessage());
        }
    }

    /**
     * Sincronizar TODAS las suscripciones con PayPal
     */
    public function syncAllWithPayPal()
    {
        $subscriptions = Subscription::whereNotNull('paypal_subscription_id')->get();
        
        if ($subscriptions->isEmpty()) {
            return redirect()->back()->with('info', 'No hay suscripciones con ID de PayPal para sincronizar.');
        }

        $synced = 0;
        $errors = 0;

        foreach ($subscriptions as $subscription) {
            try {
                $paypalStatus = $this->paypalService->getSubscriptionStatus($subscription->paypal_subscription_id);
                
                if ($paypalStatus) {
                    $newStatus = $this->mapPayPalStatus($paypalStatus['status'] ?? 'unknown');
                    
                    if ($newStatus !== $subscription->status) {
                        if ($newStatus === 'active' && $subscription->status !== 'active') {
                            $subscription->activate();
                        } elseif ($newStatus === 'cancelled' && $subscription->status !== 'cancelled') {
                            $subscription->cancel();
                        } else {
                            $subscription->status = $newStatus;
                            $subscription->save();
                        }
                        $synced++;
                    }
                }
            } catch (\Exception $e) {
                $errors++;
                Log::error('Error sincronizando suscripción', [
                    'subscription_id' => $subscription->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $message = "Sincronización completada. {$synced} suscripciones actualizadas, {$errors} errores.";
        
        if ($errors > 0) {
            return redirect()->back()->with('warning', $message);
        }
        
        return redirect()->back()->with('success', $message);
    }

    /**
     * Ver estado de una suscripción en PayPal
     */
    public function checkStatus($id)
    {
        $subscription = Subscription::findOrFail($id);
        
        if (!$subscription->paypal_subscription_id) {
            return response()->json([
                'success' => false,
                'error' => 'Esta suscripción no tiene un ID de PayPal asociado.'
            ]);
        }

        try {
            $paypalStatus = $this->paypalService->getSubscriptionStatus($subscription->paypal_subscription_id);
            
            return response()->json([
                'success' => true,
                'subscription' => [
                    'id' => $subscription->id,
                    'paypal_id' => $subscription->paypal_subscription_id,
                    'status_local' => $subscription->status,
                    'status_paypal' => $paypalStatus['status'] ?? 'unknown',
                    'details' => $paypalStatus
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mapear estado de PayPal a nuestro sistema
     */
    private function mapPayPalStatus($paypalStatus)
    {
        $map = [
            'ACTIVE' => 'active',
            'APPROVAL_PENDING' => 'pending',
            'APPROVED' => 'active',
            'SUSPENDED' => 'past_due',
            'CANCELLED' => 'cancelled',
            'EXPIRED' => 'cancelled',
        ];
        
        return $map[$paypalStatus] ?? 'pending';
    }
}