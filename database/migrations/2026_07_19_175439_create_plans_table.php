<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            // $table->string('currency', 3)->default('MXN');
            // $table->string('interval')->default('month'); // month, year
            $table->integer('voice_limit')->default(0); // 0 = ilimitado
            $table->integer('text_limit')->default(0); // 0 = ilimitado
            // $table->json('features')->nullable();
            $table->string('mercado_pago_plan_id')->nullable(); // ID en MP
            $table->boolean('is_active')->default(true);
            // $table->boolean('is_default')->default(false);
            // $table->integer('trial_days')->default(0);
            $table->timestamps();
            $table->softDeletes(); // ✅ Para eliminar sin perder historial
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};