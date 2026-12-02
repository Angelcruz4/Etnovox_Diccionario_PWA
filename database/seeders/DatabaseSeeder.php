<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PlanSeeder::class,
            DiccionarioSeeder::class,
        ]);

        // Crear usuario admin por defecto
        $adminRole = Role::where('slug', 'admin')->first();
        
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@etnovox.com',
            'password' => Hash::make('password123'),
            'role_id' => $adminRole->id,
            'email_verified_at' => now()
        ]);

        // Asignar rol admin
        $admin->roles()->attach($adminRole);

        // // Crear usuario de prueba
        // $userRole = Role::where('slug', 'user')->first();
        
        // $user = User::create([
        //     'name' => 'Usuario Prueba',
        //     'email' => 'usuario@test.com',
        //     'password' => Hash::make('password123'),
        //     'role_id' => $userRole->id,
        //     'email_verified_at' => now()
        // ]);

        // $user->roles()->attach($userRole);
        
        // // Inicializar freemium para el usuario
        // $user->initializeFreemium();
    }
}