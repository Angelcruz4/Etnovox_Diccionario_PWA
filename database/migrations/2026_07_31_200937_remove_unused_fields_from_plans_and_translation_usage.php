<?php
// database/migrations/2024_01_01_000010_remove_unused_fields_from_plans_and_translation_usage.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Eliminar campo de la tabla plans
        Schema::table('plans', function (Blueprint $table) {
            // ❌ No se usa en pagos únicos
            $table->dropColumn('paypal_plan_id');
        });

        // ✅ Eliminar campo de la tabla translation_usage
        Schema::table('translation_usage', function (Blueprint $table) {
            // ❌ No se usa (no hay reinicio de límites)
            $table->dropColumn('reset_date');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->string('paypal_plan_id')->nullable();
        });

        Schema::table('translation_usage', function (Blueprint $table) {
            $table->date('reset_date')->nullable();
        });
    }
};