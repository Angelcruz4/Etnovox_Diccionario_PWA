<?php
// database/migrations/2024_01_01_000009_remove_unused_paypal_fields.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Eliminar campos de la tabla subscriptions
        Schema::table('subscriptions', function (Blueprint $table) {
            // ❌ No se usa en pagos únicos
            $table->dropColumn('paypal_subscription_id');
            
            // ❌ No hay períodos de prueba
            $table->dropColumn('trial_ends_at');
            
            // ✅ Mantener este campo (guarda el ID de la orden)
            // $table->string('paypal_order_id')->nullable(); // ← SE MANTIENE
        });

    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('paypal_subscription_id')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
        });

    }
};