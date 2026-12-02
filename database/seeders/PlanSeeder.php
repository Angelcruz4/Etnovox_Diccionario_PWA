<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        // Plan Freemium
        Plan::create([
            'name' => 'Freemium',
            'slug' => 'freemium',
            'description' => 'Plan básico gratuito con límites',
            'price' => 0,
            // 'currency' => 'MXN',
            // 'interval' => 'month',
            'voice_limit' => 5,
            'text_limit' => 10,
            // 'features' => json_encode(['Traducción de texto básico', 'Diccionario de síntomas']),
            'is_active' => true,
            // 'is_default' => true,
            // 'trial_days' => 0
        ]);

        // Plan Pro
        Plan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'description' => 'Plan profesional con acceso ilimitado',
            'price' => 69.00,
            // 'currency' => 'MXN',
            // 'interval' => 'month',
            'voice_limit' => 0, // Ilimitado
            'text_limit' => 0, // Ilimitado
            // 'features' => json_encode([
            //     'Traducción voz a voz ilimitada',
            //     'Traducción texto a texto ilimitada',
            //     'Soporte prioritario'
            // ]),
            'is_active' => true,
            // 'is_default' => false,
            // 'trial_days' => 0
        ]);
    }
}