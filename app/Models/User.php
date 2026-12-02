<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\SoftDeletes; // ✅ AGREGAR

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes; // ✅ AGREGAR SoftDeletes

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'role_id',
        'suspended_at',      
        'suspension_reason',
        'deleted_at' // ✅ AGREGAR    
    ];

    // ✅ Para incluir usuarios eliminados en algunas consultas
    protected $dates = ['deleted_at'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Obtener las iniciales del nombre del usuario
     */
    public function getInitialsAttribute()
    {
        $name = $this->name;
        $words = explode(' ', $name);
        $initials = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }
        
        // Si solo tiene una inicial, devolver esa
        // Si tiene más de 2, tomar solo las primeras 2
        return strlen($initials) > 2 ? substr($initials, 0, 2) : $initials;
    }

    // Relaciones
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latest();
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function translationUsage()
    {
        return $this->hasMany(TranslationUsage::class);
    }

    // Métodos de verificación de roles
    public function hasRole($roleSlug)
    {
        return $this->roles()->where('slug', $roleSlug)->exists() || 
               ($this->role && $this->role->slug === $roleSlug);
    }

    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    // Métodos de suscripción
    public function hasActiveSubscription()
    {
        $subscription = $this->subscription;
        
        if (!$subscription) {
            return false;
        }
        
        // ✅ Solo 'active' es válido, 'past_due' no es activo
        if ($subscription->status !== 'active') {
            return false;
        }
        
        // ✅ Si ya expiró, marcarla como vencida (past_due)
        if ($subscription->expires_at && $subscription->expires_at->isPast()) {
            $subscription->markAsExpired();
            return false;
        }
        
        return true;
    }

    public function getPlanAttribute()
    {
        $subscription = $this->subscription;
        
        // ✅ Si tiene suscripción activa, devolver su plan
        if ($subscription && $subscription->status === 'active' && 
            $subscription->expires_at && $subscription->expires_at->isFuture()) {
            return $subscription->plan;
        }
        
        // ✅ Si la suscripción expiró, marcarla como vencida y devolver Freemium
        if ($subscription && $subscription->status === 'active' && 
            $subscription->expires_at && $subscription->expires_at->isPast()) {
            $subscription->markAsExpired();
        }
        
        // ✅ Por defecto, Freemium
        return Plan::getFreemium();
    }

    // Métodos de uso de traducciones
    public function getTranslationUsage($type)
    {
        $usage = $this->translationUsage()->where('type', $type)->first();
        
        if (!$usage) {
            $plan = $this->getPlanAttribute();
            $limit = $type === 'voice' ? $plan->voice_limit : $plan->text_limit;
            
            $usage = $this->translationUsage()->create([
                'type' => $type,
                'used' => 0,
                'limit' => $limit,
                // 'reset_date' => now()->addMonth()
            ]);
        }
        
        return $usage;
    }

    public function canTranslate($type)
    {
        // Si está suspendido, NO puede traducir
        if ($this->isSuspended()) {
            return false;
        }
        
        $plan = $this->getPlanAttribute();
        
        // Si el plan es Pro (ilimitado) y la suscripción está activa
        if ($plan->slug === 'pro') {
            // ✅ Verificar que la suscripción esté activa (no vencida)
            $subscription = $this->subscription;
            if ($subscription && $subscription->status === 'active' && 
                $subscription->expires_at && $subscription->expires_at->isFuture()) {
                return true;
            }
            // Si la suscripción expiró, volver a Freemium
            if ($subscription && $subscription->status === 'active' && 
                $subscription->expires_at && $subscription->expires_at->isPast()) {
                $subscription->markAsExpired();
            }
            // Si no está activa, usar Freemium
            $plan = Plan::getFreemium();
        }
        
        // Verificar límites de Freemium
        $usage = $this->getTranslationUsage($type);
        
        if ($usage->limit === 0) {
            return true;
        }
        
        return $usage->used < $usage->limit;
    }

    public function incrementTranslationUsage($type)
    {
        $usage = $this->getTranslationUsage($type);
        $usage->increment('used');
        
        return $usage;
    }

    public function resetTranslationUsage($type = null)
    {
        if ($type) {
            $this->translationUsage()->where('type', $type)->update(['used' => 0]);
        } else {
            $this->translationUsage()->update(['used' => 0]);
        }
    }

    // Método para inicializar usuario freemium
    public function initializeFreemium()
    {
        $freemium = Plan::getFreemium();
        
        // Crear registros de uso
        foreach (['voice', 'text'] as $type) {
            $limit = $type === 'voice' ? $freemium->voice_limit : $freemium->text_limit;
            
            $this->translationUsage()->updateOrCreate(
                ['type' => $type],
                [
                    'used' => 0,
                    'limit' => $limit,
                    // 'reset_date' => null // No se reinicia para freemium
                ]
            );
        }
    }

    public function isSuspended()
    {
        return !is_null($this->suspended_at);
    }

    public function suspend($reason = null)
    {
        $this->update([
            'suspended_at' => now(),
            'suspension_reason' => $reason
        ]);
        
        // Cancelar suscripción si tiene una activa
        if ($this->hasActiveSubscription()) {
            $this->subscription->cancel();
        }
    }

    public function unsuspend()
    {
        $this->update([
            'suspended_at' => null,
            'suspension_reason' => null
        ]);
    }
}
