<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        // ✅ INCLUIR USUARIOS Y PLANES ELIMINADOS (soft deletes)
        $query = Transaction::with([
            'user' => function($query) {
                $query->withTrashed(); // ✅ Incluir usuarios eliminados
            },
            'subscription.plan' => function($query) {
                $query->withTrashed(); // ✅ Incluir planes eliminados
            }
        ]);

        //  Filtro por usuario (búsqueda)
        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->withTrashed() // ✅ Incluir eliminados en la búsqueda
                  ->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        //  Filtro por estado
        if ($request->status) {
            $query->where('status', $request->status);
        }

        //  Filtro por método de pago
        if ($request->payment_method) {
            $query->where('payment_method', $request->payment_method);
        }

        //  Filtro por plan (a través de la suscripción)
        if ($request->plan_id) {
            $query->whereHas('subscription', function($q) use ($request) {
                $q->where('plan_id', $request->plan_id);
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

        //  Obtener transacciones paginadas
        $transactions = $query->latest()->paginate(20);

        // Calcular total general de TODAS las transacciones CON FILTROS
        $totalGeneralFiltrado = $query->where('status', 'approved')->sum('amount');

        //  Calcular total de la página actual
        $totalPagina = $transactions->where('status', 'approved')->sum('amount');

        //  Obtener datos para filtros
        $usuarios = User::withTrashed()->get(); // ✅ Incluir usuarios eliminados
        
        // SOLO planes de pago (excluir Freemium y planes inactivos)
        $planes = Plan::withTrashed() // ✅ Incluir planes eliminados
            ->where('is_active', true)
            ->where('price', '>', 0)
            ->get();

        return view('admin.transacciones.index', compact(
            'transactions',
            'totalGeneralFiltrado',
            'totalPagina',
            'usuarios',
            'planes'
        ));
    }

    /**
     * Exportar transacciones a PDF
     */
    public function exportPDF(Request $request)
    {
        // ✅ Aplicar los mismos filtros que en el index
        $query = Transaction::with([
            'user' => function($query) {
                $query->withTrashed();
            },
            'subscription.plan' => function($query) {
                $query->withTrashed();
            }
        ]);

        // Filtro por usuario (búsqueda)
        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->withTrashed()
                  ->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        // Filtro por estado
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filtro por plan
        if ($request->plan_id) {
            $query->whereHas('subscription', function($q) use ($request) {
                $q->where('plan_id', $request->plan_id);
            });
        }

        // Filtro por fecha desde
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filtro por fecha hasta
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // ✅ Obtener TODAS las transacciones filtradas (sin paginación)
        $transactions = $query->latest()->get();

        // ✅ Calcular totales
        $totalGeneral = $transactions->where('status', 'approved')->sum('amount');
        
        // ✅ Resumen por estado
        $totalAprobadas = $transactions->where('status', 'approved')->count();
        $totalPendientes = $transactions->where('status', 'pending')->count();
        $totalRechazadas = $transactions->where('status', 'rejected')->count();

        // ✅ Obtener filtros aplicados para mostrarlos en el PDF
        $filtros = [
            'search' => $request->search,
            'status' => $request->status,
            'plan_id' => $request->plan_id,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
        ];

        // ✅ Obtener nombre del plan si está filtrado
        $planNombre = null;
        if ($request->plan_id) {
            $plan = Plan::withTrashed()->find($request->plan_id); // ✅ Incluir eliminados
            $planNombre = $plan ? $plan->name : null;
        }

        // ✅ Datos para el PDF
        $data = [
            'transactions' => $transactions,
            'totalGeneral' => $totalGeneral,
            'totalAprobadas' => $totalAprobadas,
            'totalPendientes' => $totalPendientes,
            'totalRechazadas' => $totalRechazadas,
            'filtros' => $filtros,
            'planNombre' => $planNombre,
            'fechaGeneracion' => now()->format('d/m/Y H:i:s'),
            'totalRegistros' => $transactions->count(),
        ];

        // ✅ Generar PDF
        $pdf = Pdf::loadView('admin.transacciones.pdf', $data);
        
        // ✅ Configurar PDF
        $pdf->setPaper('a4', 'landscape');
        $pdf->setOptions([
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);

        // ✅ Nombre del archivo con fecha y hora
        $nombreArchivo = 'transacciones_' . now()->format('Y-m-d_H-i') . '.pdf';

        // ✅ Descargar PDF
        return $pdf->stream($nombreArchivo);
    }
}