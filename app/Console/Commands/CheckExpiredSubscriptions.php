<?php
// app/Console/Commands/CheckExpiredSubscriptions.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckExpiredSubscriptions extends Command
{
    protected $signature = 'subscriptions:check-expired';
    protected $description = 'Verifica y marca suscripciones vencidas';

    public function handle()
    {
        $this->info('🔍 Verificando suscripciones vencidas...');
        
        // ✅ Buscar suscripciones activas que ya expiraron
        $expiredSubscriptions = Subscription::where('status', 'active')
            ->where('expires_at', '<=', Carbon::now())
            ->get();

        if ($expiredSubscriptions->isEmpty()) {
            $this->info('✅ No hay suscripciones vencidas.');
            return;
        }

        $this->info("📊 Se encontraron {$expiredSubscriptions->count()} suscripciones vencidas.");

        $count = 0;
        foreach ($expiredSubscriptions as $subscription) {
            $this->line("   ⏳ Procesando suscripción #{$subscription->id} de {$subscription->user->email}");
            
            // ✅ Marcar como vencida (past_due), NO como cancelada
            $subscription->markAsExpired();
            
            Log::info('Suscripción marcada como vencida', [
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id,
                'user_email' => $subscription->user->email,
                'plan' => $subscription->plan->name,
                'expired_at' => $subscription->expires_at
            ]);
            
            $count++;
        }

        $this->info("✅ Se procesaron {$count} suscripciones vencidas.");
        
        return Command::SUCCESS;
    }
}