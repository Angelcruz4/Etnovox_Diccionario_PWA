<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SubscriptionController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/dashboard', function () {
    return view('inicio');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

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
    Route::get('/ayuda', function () {
        return view('cuenta.ayuda');
    })->name('ayuda');

    // VISTA CHECKOUT
    Route::get('/checkout', function () {
        return view('cuenta.checkout');
    })->name('checkout');

});

Route::get('/descargar', function () {
    return view('descargar');
})->name('descargar');

Route::get('/auth/google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback']);

// Rutas de pago (protegidas)
Route::middleware(['auth', 'payment.method'])->group(function () {
    // Ver método de pago
    Route::get('/metodo-pago', [PaymentController::class, 'metodoPago'])->name('payment.method');
    
    // Ver historial de pagos (solo autenticación, no necesita verificar método)
    Route::get('/historial-pagos', [PaymentController::class, 'historial'])->name('payment.historial');
    
    // Procesar checkout
    Route::post('/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
    
    // Cancelar suscripción
    Route::post('/cancelar-suscripcion', [PaymentController::class, 'cancelSubscription'])->name('payment.cancel.subscription');
});

// Rutas de éxito/fallo de pago
Route::get('/pago/exito', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/pago/fallo', [PaymentController::class, 'failure'])->name('payment.failure');
Route::get('/pago/pendiente', [PaymentController::class, 'pending'])->name('payment.pending');
Route::get('/suscripcion/exito', [PaymentController::class, 'subscriptionSuccess'])->name('payment.subscription.success');

// Webhook de Mercado Pago (sin autenticación)
Route::post('/webhook/mercadopago', [WebhookController::class, 'handle'])->name('webhook.mercadopago');

// Rutas del panel administrativo
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Usuarios
    Route::resource('usuarios', UserController::class)->except(['create', 'store']);
    Route::post('/usuarios/{id}/toggle-subscription', [UserController::class, 'toggleSubscription'])->name('usuarios.toggle.subscription');
    
    // Planes
    Route::resource('planes', PlanController::class)->only(['index', 'edit', 'update']);
    
    // Suscripciones
    Route::get('/suscripciones', [SubscriptionController::class, 'index'])->name('suscripciones.index');
    Route::post('/suscripciones/{id}/sync', [SubscriptionController::class, 'syncWithMP'])->name('suscripciones.sync');
});

Route::get('/test-mp', function () {
    try {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'Necesitas iniciar sesión'
            ], 401);
        }
        
        $plan = \App\Models\Plan::where('slug', 'pro')->first();
        if (!$plan) {
            return response()->json([
                'success' => false,
                'error' => 'Plan Pro no encontrado. Ejecuta php artisan db:seed'
            ], 404);
        }
        
        $mp = new \App\Services\MercadoPagoService();
        $result = $mp->createPreference($plan, $user);
        
        return response()->json([
            'success' => true,
            'preference_id' => $result['id'],
            'init_point' => $result['init_point'],
            'plan' => [
                'id' => $plan->id,
                'name' => $plan->name,
                'price' => $plan->price
            ],
            'user' => [
                'id' => $user->id,
                'email' => $user->email
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
})->middleware('auth');

Route::get('/test-mp-direct', function () {
    try {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Necesitas iniciar sesión'], 401);
        }
        
        $token = env('MERCADO_PAGO_ACCESS_TOKEN');
        
        $data = [
            "items" => [
                [
                    "title" => "EtnoVox Pro",
                    "quantity" => 1,
                    "unit_price" => 69.00,
                    "currency_id" => "MXN"
                ]
            ],
            "payer" => [
                "email" => $user->email
            ],
            "back_urls" => [
                "success" => "http://127.0.0.1:8000/pago/exito",
                "failure" => "http://127.0.0.1:8000/pago/fallo"
            ],
            "external_reference" => "user_{$user->id}"
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.mercadopago.com/checkout/preferences');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $responseData = json_decode($response, true);
        
        if ($httpCode === 200 || $httpCode === 201) {
            return response()->json([
                'success' => true,
                'preference_id' => $responseData['id'] ?? null,
                'init_point' => $responseData['init_point'] ?? null,
                'sandbox_init_point' => $responseData['sandbox_init_point'] ?? null,
                'response' => $responseData
            ]);
        } else {
            return response()->json([
                'success' => false,
                'http_code' => $httpCode,
                'error' => $responseData['message'] ?? 'Error desconocido',
                'details' => $responseData
            ], $httpCode);
        }
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
})->middleware('auth');

// routes/web.php
Route::get('/pago-test', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login');
    }
    
    $token = 'TEST-5719696170461890-071913-bdc8f26c609f32db7d71cf31bf7ab454-429637528';
    
    $data = [
        "items" => [
            [
                "title" => "EtnoVox Pro - TEST",
                "quantity" => 1,
                "unit_price" => 1.00,
                "currency_id" => "MXN"
            ]
        ],
        "payer" => [
            "email" => $user->email
        ],
        "back_urls" => [
            "success" => "http://127.0.0.1:8000/pago/exito",
            "failure" => "http://127.0.0.1:8000/pago/fallo"
        ]
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.mercadopago.com/checkout/preferences');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 201) {
        $result = json_decode($response, true);
        return redirect($result['sandbox_init_point']);
    }
    
    return response()->json([
        'error' => 'Error',
        'http_code' => $httpCode,
        'response' => json_decode($response, true)
    ]);
})->middleware('auth');

// routes/web.php - Agrega esta ruta AL FINAL
Route::get('/simular-pago', function () {
    $user = Auth::user();
    
    if (!$user) {
        return redirect()->route('login');
    }
    
    // Buscar el plan Pro
    $plan = \App\Models\Plan::where('slug', 'pro')->first();
    
    if (!$plan) {
        return redirect()->back()->with('error', 'Plan Pro no encontrado');
    }
    
    // Crear una transacción aprobada
    $transaction = \App\Models\Transaction::create([
        'user_id' => $user->id,
        'transaction_id' => 'simulado_' . uniqid(),
        'amount' => $plan->price,
        'currency' => 'MXN',
        'status' => 'approved',
        'description' => 'Pago por ' . $plan->name . ' (SIMULADO)',
        'paid_at' => now(),
        'metadata' => ['plan_id' => $plan->id, 'simulated' => true]
    ]);
    
    // Activar suscripción
    $subscription = \App\Models\Subscription::updateOrCreate(
        ['user_id' => $user->id, 'status' => 'active'],
        [
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now(),
            'expires_at' => now()->addMonth()
        ]
    );
    
    $transaction->update(['subscription_id' => $subscription->id]);
    
    // Limpiar límites y poner ilimitado
    $user->resetTranslationUsage();
    foreach (['voice', 'text'] as $type) {
        $user->translationUsage()->updateOrCreate(
            ['type' => $type],
            ['limit' => 0, 'used' => 0]
        );
    }
    
    return redirect()->route('payment.method')->with('success', '✅ ¡Suscripción Pro activada! (Simulación de pago exitoso)');
})->middleware('auth')->name('simular.pago');
require __DIR__.'/auth.php';
