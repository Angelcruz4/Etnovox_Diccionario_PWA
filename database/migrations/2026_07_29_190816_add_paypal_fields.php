<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->string('paypal_plan_id')->nullable()->after('is_active');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('paypal_subscription_id')->nullable()->after('metadata');
            $table->string('paypal_order_id')->nullable()->after('paypal_subscription_id');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('paypal_payment_id')->nullable()->after('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('paypal_plan_id');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['paypal_subscription_id', 'paypal_order_id']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('paypal_payment_id');
        });
    }
};