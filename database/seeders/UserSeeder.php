<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\TranslationUsage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX'); // Faker en español mexicano
        
        // Obtener roles y planes
        $userRole = Role::where('slug', 'user')->first();
        $adminRole = Role::where('slug', 'admin')->first();
        $freemiumPlan = Plan::where('slug', 'freemium')->first();
        $proPlan = Plan::where('slug', 'pro')->first();
        
        if (!$userRole || !$freemiumPlan) {
            $this->command->error('⚠️ Ejecuta primero: php artisan db:seed --class=RoleSeeder');
            $this->command->error('⚠️ Ejecuta primero: php artisan db:seed --class=PlanSeeder');
            return;
        }

        $this->command->info('🚀 Creando 1000 usuarios de prueba...');
        $progressBar = $this->command->getOutput()->createProgressBar(1000);
        $progressBar->start();

        $users = [];
        $emails = [];
        $names = [];

        // Generar 1000 usuarios
        for ($i = 0; $i < 1000; $i++) {
            // Generar nombre y email únicos
            do {
                $firstName = $faker->firstName();
                $lastName = $faker->lastName();
                $name = $firstName . ' ' . $lastName;
            } while (in_array($name, $names));
            $names[] = $name;

            do {
                $email = strtolower($firstName . '.' . $lastName . '.' . rand(100, 999) . '@' . $faker->freeEmailDomain());
            } while (in_array($email, $emails));
            $emails[] = $email;

            // Decidir si es admin (solo 3 admins)
            $isAdmin = $i < 3;
            $roleId = $isAdmin ? $adminRole->id : $userRole->id;

            // Crear usuario
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role_id' => $roleId,
                'email_verified_at' => $faker->boolean(80) ? now()->subDays(rand(1, 365)) : null,
                'suspended_at' => $faker->boolean(5) ? now()->subDays(rand(1, 30)) : null, // 5% suspendidos
                'suspension_reason' => null,
                'created_at' => now()->subDays(rand(1, 365)),
                'updated_at' => now(),
            ]);

            // Asignar rol
            $user->roles()->attach($roleId);

            // ============================================
            // DECIDIR PLAN (Pro vs Freemium)
            // ============================================
            $isPro = $faker->boolean(25); // 25% de usuarios serán Pro
            
            if ($isPro && $proPlan) {
                // Usuario PRO
                $startDate = now()->subMonths(rand(1, 12));
                $expiresAt = $startDate->copy()->addMonth();
                
                // Crear suscripción activa
                $subscription = Subscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $proPlan->id,
                    'status' => 'active',
                    'starts_at' => $startDate,
                    'expires_at' => $expiresAt,
                    'created_at' => $startDate,
                    'updated_at' => now(),
                ]);

                // Configurar límites ILIMITADOS para Pro
                foreach (['voice', 'text'] as $type) {
                    TranslationUsage::create([
                        'user_id' => $user->id,
                        'type' => $type,
                        'used' => rand(0, 500), // Usos aleatorios
                        'limit' => 0, // Ilimitado
                        'created_at' => $startDate,
                        'updated_at' => now(),
                    ]);
                }

                // Crear transacciones de pago
                $numPayments = rand(1, 12);
                for ($j = 0; $j < $numPayments; $j++) {
                    $paymentDate = $startDate->copy()->addMonths($j);
                    if ($paymentDate->lte(now())) {
                        Transaction::create([
                            'user_id' => $user->id,
                            'subscription_id' => $subscription->id,
                            'transaction_id' => 'sim_' . Str::random(20),
                            'amount' => $proPlan->price,
                            'currency' => 'MXN',
                            'status' => 'approved',
                            'payment_method' => $faker->randomElement(['credit_card', 'oxxo', 'paypal']),
                            'description' => 'Pago por ' . $proPlan->name,
                            'paid_at' => $paymentDate,
                            'created_at' => $paymentDate,
                            'updated_at' => $paymentDate,
                        ]);
                    }
                }

                $user->save();

            } else {
                // Usuario FREEMIUM
                $user->initializeFreemium();
                
                // Registrar usos de traducción para Freemium
                $voiceUsage = TranslationUsage::where('user_id', $user->id)->where('type', 'voice')->first();
                $textUsage = TranslationUsage::where('user_id', $user->id)->where('type', 'text')->first();
                
                if ($voiceUsage) {
                    $voiceUsage->used = rand(0, min(5, rand(0, 10))); // Máximo 5
                    $voiceUsage->save();
                }
                
                if ($textUsage) {
                    $textUsage->used = rand(0, min(10, rand(0, 20))); // Máximo 10
                    $textUsage->save();
                }

                // Algunos usuarios freemium intentaron pagar pero fallaron
                if ($faker->boolean(10)) {
                    Transaction::create([
                        'user_id' => $user->id,
                        'subscription_id' => null,
                        'transaction_id' => 'failed_' . Str::random(20),
                        'amount' => $freemiumPlan->price,
                        'currency' => 'MXN',
                        'status' => $faker->randomElement(['pending', 'rejected']),
                        'payment_method' => $faker->randomElement(['credit_card', 'oxxo']),
                        'description' => 'Intento de pago por ' . $freemiumPlan->name,
                        'paid_at' => null,
                        'created_at' => now()->subDays(rand(1, 30)),
                        'updated_at' => now(),
                    ]);
                }
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->command->newLine(2);
        $this->command->info('✅ 1000 usuarios creados exitosamente!');
        $this->command->info('📊 Estadísticas:');
        $this->command->info('   - Usuarios totales: ' . User::count());
        $this->command->info('   - Usuarios Pro: ' . Subscription::where('status', 'active')->count());
        $this->command->info('   - Usuarios suspendidos: ' . User::whereNotNull('suspended_at')->count());
        $this->command->info('   - Transacciones: ' . Transaction::count());
    }
}