<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'status',
        'starts_at',
        'expires_at',
        // 'trial_ends_at',
        'canceled_at',
        // 'paypal_subscription_id',
        'paypal_order_id',
        'metadata'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        // 'trial_ends_at' => 'datetime',
        'canceled_at' => 'datetime',
        'metadata' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class)->withTrashed();
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function isActive()
    {
        return $this->status === 'active' && (!$this->expires_at || $this->expires_at->isFuture());
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function cancel()
    {
        $this->status = 'cancelled';
        $this->canceled_at = now();
        $this->save();
        
        // Cambiar a freemium
        $freemium = Plan::getFreemium();
        $this->user->resetTranslationUsage();
        $this->user->initializeFreemium();
        
        return $this;
    }

    // ✅ NUEVO: Método para marcar como vencida
    public function markAsExpired()
    {
        $this->status = 'past_due';
        $this->save();
        
        // Cambiar a freemium
        $freemium = Plan::getFreemium();
        $this->user->resetTranslationUsage();
        $this->user->initializeFreemium();
        
        return $this;
    }

    public function activate()
    {
        $this->status = 'active';
        $this->starts_at = now();
        $this->expires_at = now()->addMonth();
        $this->save();
        
        // ✅ ACTUALIZAR LÍMITES SEGÚN EL PLAN
        $plan = $this->plan;
        $user = $this->user;
        
        // Limpiar límites anteriores primero
        $user->resetTranslationUsage();
        
        // Configurar límites según el plan
        foreach (['voice', 'text'] as $type) {
            $limit = $type === 'voice' ? $plan->voice_limit : $plan->text_limit;
            
            $user->translationUsage()->updateOrCreate(
                ['type' => $type],
                [
                    'used' => 0,
                    'limit' => $limit,
                    // 'reset_date' => null
                ]
            );
        }
        
        return $this;
    }
    
}