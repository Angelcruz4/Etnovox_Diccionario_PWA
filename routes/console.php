<?php
// routes/console.php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ PROGRAMAR VERIFICACIÓN DE SUSCRIPCIONES VENCIDAS
// La forma correcta es everyMinute() (sin "One")

// Opción 1: Cada minuto (para pruebas)
Schedule::command('subscriptions:check-expired')
    ->everyMinute()
    ->onSuccess(function () {
        Log::info('✅ Cron de suscripciones vencidas ejecutado correctamente');
    })
    ->onFailure(function () {
        Log::error('❌ Error al ejecutar cron de suscripciones vencidas');
    });

// Opción 2: Cada hora (recomendado para producción)
// Schedule::command('subscriptions:check-expired')->hourly();

// Opción 3: Cada 15 minutos
// Schedule::command('subscriptions:check-expired')->everyFifteenMinutes();