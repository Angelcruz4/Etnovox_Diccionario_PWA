<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('mercado_pago_plan_id');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('mercado_pago_subscription_id');
            $table->dropColumn('mercado_pago_preapproval_id');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->string('mercado_pago_plan_id')->nullable();
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('mercado_pago_subscription_id')->nullable();
            $table->string('mercado_pago_preapproval_id')->nullable();
        });
    }
};