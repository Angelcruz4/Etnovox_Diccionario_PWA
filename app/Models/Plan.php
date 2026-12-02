<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        // 'currency',
        // 'interval',
        'voice_limit',
        'text_limit',
        // 'features',
        // 'paypal_plan_id',
        'is_active',
        // 'is_default',
        // 'trial_days'
    ];

    protected $casts = [
        // 'features' => 'array',
        'is_active' => 'boolean',
        // 'is_default' => 'boolean',
        'price' => 'decimal:2'
    ];

    protected $dates = ['deleted_at'];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // ✅ Verificar si el plan es de los que NO se pueden eliminar
    public function isProtected()
    {
        return in_array($this->slug, ['freemium', 'pro']);
    }

    public static function getFreemium()
    {
        return self::where('slug', 'freemium')->first();
    }

    public static function getPro()
    {
        return self::where('slug', 'pro')->first();
    }

    public function isUnlimited()
    {
        return $this->voice_limit === 0 && $this->text_limit === 0;
    }

    public function getFormattedPrice()
    {
        return number_format($this->price, 2) . ' MXN';
    }
}