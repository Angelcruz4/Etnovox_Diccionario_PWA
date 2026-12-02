<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DictionarySuggestionController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\PayPalWebhookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Admin\TransactionController;

use App\Models\Plan;

// ============================================================
// 1. RUTAS PÚBLICAS (Cualquier persona puede acceder)
// ============================================================

// >>> CAPTURA: Vista de Inicio y Catalogo de Suscripciones (/ -> inicio.blade.php)
Route::get('/', function () {
    // Si el usuario está autenticado y es admin, redirigir al panel admin
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    
    // Si es usuario normal o no está autenticado, mostrar la vista de inicio
    $planes = Plan::where('is_active', true)->get();
    return view('inicio', compact('planes'));

})->name('inicio');

Route::get('/descargar', function () {
    // Si el usuario está autenticado y es admin, redirigir al panel admin
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('descargar');
})->name('descargar');

Route::get('/terminos', function () {
    // Si el usuario está autenticado y es admin, redirigir al panel admin
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('terminos');
})->name('terminos');

Route::get('/privacidad', function () {
    // Si el usuario está autenticado y es admin, redirigir al panel admin
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('privacidad');
})->name('privacidad');

Route::get('/nosotros', function () {
    // Si el usuario está autenticado y es admin, redirigir al panel admin
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('nosotros');
})->name('nosotros');

Route::get('/equipo', function () {
    // Si el usuario está autenticado y es admin, redirigir al panel admin
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('equipo');
})->name('equipo');

Route::get('/ayuda', function () {
    // Si el usuario está autenticado y es admin, redirigir al panel admin
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('ayuda');
})->name('ayuda');

// >>> CAPTURA: Vista Principal de Diccionario y Traduccion (/dashboard -> dashboard.blade.php)
Route::get('/dashboard', function () {
    $diccionario = DB::table('diccionario')
        ->orderBy('tseltal')
        ->get();

    return view('dashboard', compact('diccionario'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/dictionary/suggestions', [DictionarySuggestionController::class, 'store'])
    ->middleware(['auth', 'verified', 'throttle:10,1'])
    ->name('dictionary.suggestions.store');

// ============================================
// >>> CAPTURA: Autenticacion Social con Google OAuth (/auth/google)
// ============================================
Route::get('/auth/google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback']);

// ============================================================
// RUTAS DE EDITAR PERFIL (Requieren autenticación y no estar suspendido)
// ============================================================

Route::middleware(['auth', 'suspended'])->group(function () {
    
    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


// ============================================================
// 2. RUTAS DE USUARIO NORMAL (SOLO usuarios, NO admin)
// ============================================================

Route::middleware(['auth', 'user', 'suspended'])->group(function () {

    // VISTA ADMINISTRAR CUENTA
    Route::get('/admin_cuenta', function () {
        return view('cuenta.admin_cuenta');
    })->name('admin_cuenta');

    // VISTA EDITAR PERFIL
    Route::get('/editar_perfil', function () {
        return view('cuenta.editar_perfil');
    })->name('editar_perfil');

    // VISTA ADMINISTRAR SUSCRIPCIÓN
    Route::get('/admin_suscripcion', function () {
        return view('cuenta.admin_suscripcion');
    })->name('admin_suscripcion');

    // VISTA CAMBIAR CONTRASEÑA
    Route::get('/cambiar_contrasena', function () {
        return view('cuenta.cambiar_contrasena');
    })->name('cambiar_contrasena');

    // VISTA AYUDA
    // Route::get('/ayuda', function () {
    //     return view('cuenta.ayuda');
    // })->name('ayuda');

    // >>> CAPTURA: Vista de Pasarela y Proceso de Compra (/checkout/{plan_id?} -> cuenta.checkout.blade.php)
    Route::get('/checkout/{plan_id?}', function ($plan_id = null) {
        // Si no se pasa plan_id, usar el plan Pro por defecto
        if (!$plan_id) {
            $plan = \App\Models\Plan::where('slug', 'pro')->first();
        } else {
            $plan = \App\Models\Plan::findOrFail($plan_id);
        }
        
        // Verificar que el plan esté activo y tenga precio > 0
        if (!$plan || !$plan->is_active || $plan->price == 0) {
            return redirect()->route('inicio')->with('error', 'Plan no disponible.');
        }
        
        return view('cuenta.checkout', compact('plan'));
    })->middleware(['auth'])->name('checkout');

});


// ============================================
// RUTAS DE PAGO (Requieren autenticación)
// ============================================
Route::middleware(['auth', 'user', 'suspended'])->group(function () {
    // Route::get('/metodo-pago', [PaymentController::class, 'metodoPago'])->name('payment.method');
    Route::get('/historial-pagos', [PaymentController::class, 'historial'])->name('payment.historial');
    Route::post('/cancelar-suscripcion', [PaymentController::class, 'cancelSubscription'])->name('payment.cancel.subscription');
    
    // ✅ PayPal
    Route::post('/paypal/create-payment', [PayPalController::class, 'createPayment'])->name('paypal.create');
    Route::get('/paypal/payment-success', [PayPalController::class, 'paymentSuccess'])->name('paypal.payment.success');
    Route::get('/paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.cancel');
});

// ============================================
// RUTAS DE CALLBACK DE PAGO (Públicas)
// ============================================

// ✅ Ruta limpia para mostrar el éxito (sin parámetros en URL)
Route::get('/pago/exitoso', function () {
    return view('payment.success', [
        'message' => session('success') ?? '¡Suscripción activada exitosamente!'
    ]);
})->name('payment.success.clean');

// Ruta de fallo - Redirige y limpia los parámetros
Route::get('/pago/fallo', function (Request $request) {
    // Registrar el fallo en logs (opcional)
    Log::warning('Pago fallido - PayPal callback', [
        'subscription_id' => $request->query('subscription_id'),
        'token' => $request->query('token'),
        'user_id' => Auth::id(),
        'ip' => $request->ip()
    ]);
    
    // Redirigir a una vista limpia sin parámetros en la URL
    return redirect()->route('payment.failure.clean')->with('error', 'Hubo un problema con tu pago. Por favor, intenta nuevamente.');
})->name('payment.failure');

// ✅ Nueva ruta limpia para mostrar el error
Route::get('/pago/fallido', function () {
    return view('payment.failure', [
        'message' => 'Hubo un problema con tu pago. Por favor, intenta nuevamente.'
    ]);
})->name('payment.failure.clean');


Route::get('/pago/pendiente', [PaymentController::class, 'pending'])->name('payment.pending');

// ✅ Ruta limpia para pendiente
Route::get('/pago/en-proceso', function () {
    return view('payment.pending', [
        'message' => session('info') ?? 'Tu pago está siendo procesado.'
    ]);
})->name('payment.pending.clean');

// ============================================
// WEBHOOK DE PAYPAL (Público)
// ============================================
Route::post('/webhook/paypal', [PayPalWebhookController::class, 'handle'])->name('webhook.paypal');

// ============================================================
// >>> CAPTURA: Panel de Control Administrativo (/admin -> Prefijo admin)
// ============================================================
Route::prefix('admin')->middleware(['auth', 'admin', 'suspended'])->name('admin.')->group(function () {
    
    // Dashboard principal
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Usuarios - NUEVAS ACCIONES
    Route::resource('usuarios', UserController::class);
    
    // Acciones especiales
    Route::post('/usuarios/{id}/suspend', [UserController::class, 'suspend'])->name('usuarios.suspend');
    Route::post('/usuarios/{id}/unsuspend', [UserController::class, 'unsuspend'])->name('usuarios.unsuspend');
    Route::post('/usuarios/{id}/cancel-subscription', [UserController::class, 'cancelSubscription'])->name('usuarios.cancel-subscription');
    Route::post('/usuarios/{id}/toggle-subscription', [UserController::class, 'toggleSubscription'])->name('usuarios.toggle.subscription');

    // Gestión de Planes
    Route::resource('planes', PlanController::class);
    
    // Gestión de Suscripciones
    Route::get('/suscripciones', [SubscriptionController::class, 'index'])->name('suscripciones.index');
    Route::post('/suscripciones/{id}/sync', [SubscriptionController::class, 'syncWithMP'])->name('suscripciones.sync');
    Route::get('/suscripciones/export-pdf', [SubscriptionController::class, 'exportPDF'])->name('suscripciones.export');

    //Gestión de Transacciones
    Route::get('/transacciones', [TransactionController::class, 'index'])->name('transacciones.index');
    Route::get('/transacciones/export-pdf', [TransactionController::class, 'exportPDF'])->name('transacciones.export');
});


require __DIR__.'/auth.php';
