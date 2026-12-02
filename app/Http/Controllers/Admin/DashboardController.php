<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\TranslationUsage;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        // ============================================
        // FILTROS
        // ============================================
        
        // Filtro de fecha (para ingresos)
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        
        // ============================================
        // ESTADÍSTICAS GENERALES
        // ============================================
        
        // Usuarios totales
        $totalUsers = User::count();
        
        // Usuarios nuevos (últimos 30 días)
        $newUsers = User::where('created_at', '>=', now()->subDays(30))->count();
        
        // Suscripciones activas
        $totalSubscriptions = Subscription::where('status', 'active')->count();
        
        // Suscripciones vencidas (past_due)
        $expiredSubscriptions = Subscription::where('status', 'past_due')->count();
        
        // Suscripciones canceladas
        $cancelledSubscriptions = Subscription::where('status', 'cancelled')->count();
        
        // Usuarios por plan
        $freemiumUsers = User::whereDoesntHave('subscription', function($query) {
            $query->where('status', 'active');
        })->count();
        
        $proUsers = $totalSubscriptions;
        
        // Usuarios suspendidos
        $suspendedUsers = User::whereNotNull('suspended_at')->count();
        
        // ============================================
        // INGRESOS
        // ============================================
        
        $revenueQuery = Transaction::where('status', 'approved');
        
        if ($dateFrom) {
            $revenueQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $revenueQuery->whereDate('created_at', '<=', $dateTo);
        }
        
        $totalRevenue = $revenueQuery->sum('amount');
        
        // Ingresos del mes actual
        $monthlyRevenue = Transaction::where('status', 'approved')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        
        // Ingresos del mes anterior
        $lastMonthRevenue = Transaction::where('status', 'approved')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('amount');
        
        // Comparación con el mes anterior (porcentaje)
        $revenueChange = 0;
        if ($lastMonthRevenue > 0) {
            $revenueChange = (($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100;
        }
        
        // ============================================
        // TRADUCCIONES
        // ============================================
        
        $totalVoiceTranslations = TranslationUsage::where('type', 'voice')->sum('used');
        $totalTextTranslations = TranslationUsage::where('type', 'text')->sum('used');
        
        // Traducciones en los últimos 30 días (aproximado)
        $recentVoiceTranslations = TranslationUsage::where('type', 'voice')
            ->where('updated_at', '>=', now()->subDays(30))
            ->sum('used');
        $recentTextTranslations = TranslationUsage::where('type', 'text')
            ->where('updated_at', '>=', now()->subDays(30))
            ->sum('used');
        
        // ============================================
        // INGRESOS POR MES (últimos 6 meses)
        // ============================================
        
        $monthlyRevenueChart = Transaction::where('status', 'approved')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function ($item) {
                $monthName = date('M', mktime(0, 0, 0, $item->month, 1));
                return [
                    'label' => $monthName . ' ' . $item->year,
                    'total' => $item->total
                ];
            });
        
        // Si no hay datos, mostrar meses vacíos
        if ($monthlyRevenueChart->isEmpty()) {
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $monthlyRevenueChart->push([
                    'label' => $date->format('M Y'),
                    'total' => 0
                ]);
            }
        }
        
        // ============================================
        // PLANES MÁS POPULARES
        // ============================================
        
        $topPlans = Plan::withTrashed() // ✅ Incluir planes eliminados
            ->withCount(['subscriptions' => function($query) {
                $query->where('status', 'active');
            }])
            ->where('is_active', true)
            ->orderBy('subscriptions_count', 'desc')
            ->take(5)
            ->get();
        
        // ============================================
        // TRANSACCIONES RECIENTES
        // ============================================
        
        $recentTransactions = Transaction::with([
            'user' => function($query) {
                $query->withTrashed(); // ✅ Incluir usuarios eliminados
            },
            'subscription.plan' => function($query) {
                $query->withTrashed(); // ✅ Incluir planes eliminados
            }
        ])
            ->latest()
            ->take(10)
            ->get();
        
        // ============================================
        // USUARIOS RECIENTES
        // ============================================
        
        $recentUsers = User::with(['subscription.plan' => function($query) {
                $query->withTrashed(); // ✅ Incluir planes eliminados
            }])
            ->latest()
            ->take(10)
            ->get();
        
        // ============================================
        // DATOS PARA FILTROS
        // ============================================
        
        $planes = Plan::withTrashed() // ✅ Incluir planes eliminados
            ->where('is_active', true)
            ->get();
        
        // ============================================
        // RETORNAR VISTA
        // ============================================
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'newUsers',
            'totalSubscriptions',
            'expiredSubscriptions',
            'cancelledSubscriptions',
            'freemiumUsers',
            'proUsers',
            'suspendedUsers',
            'totalRevenue',
            'monthlyRevenue',
            'lastMonthRevenue',
            'revenueChange',
            'totalVoiceTranslations',
            'totalTextTranslations',
            'recentVoiceTranslations',
            'recentTextTranslations',
            'monthlyRevenueChart',
            'topPlans',
            'recentTransactions',
            'recentUsers',
            'planes',
            'dateFrom',
            'dateTo'
        ));
    }
}