<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Role;

class SocialiteController extends Controller
{
    /**
     * Redirige al usuario a Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Callback de Google.
     */
    public function handleGoogleCallback()
    {
        try {

            $googleUser = Socialite::driver('google')->user();

        } catch (\Exception $e) {

            return redirect()
                ->route('login')
                ->with('error', 'No fue posible iniciar sesión con Google. Inténtalo nuevamente.');

        }

        // Buscar usuario por email (INCLUYENDO ELIMINADOS)
        $user = User::withTrashed()->where('email', $googleUser->getEmail())->first();

        // Si el usuario existe y está SUSPENDIDO (incluso eliminado)
        if ($user && $user->isSuspended()) {
            return redirect()->route('login')
                ->with('error', 'Esta cuenta ha sido suspendida. No puedes acceder con este correo electrónico.');
        }

        // Si el usuario existe eliminado (PERO NO SUSPENDIDO), restaurarlo
        if ($user && $user->trashed() && !$user->isSuspended()) {
            $user->restore();
            
            // Actualizar datos
            $user->update([
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
                'suspended_at' => null,
                'suspension_reason' => null,
            ]);
            
            Log::info('Usuario restaurado automáticamente desde Google Login', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);
            
            Auth::login($user, true);
            return redirect()->route('dashboard')
                ->with('info', 'Tu cuenta ha sido reactivada. ¡Bienvenido de vuelta!');
        }

        // Si no existe, lo creamos
        if (!$user) {

            $user = User::create([

                'name' => $googleUser->getName(),

                'email' => $googleUser->getEmail(),

                'google_id' => $googleUser->getId(),

                'avatar' => $googleUser->getAvatar(),

                'email_verified_at' => now(),

                'password' => Hash::make(Str::random(40)),

            ]);

                // =============================================
                // AGREGAR: Asignar rol de usuario
                // =============================================
                $userRole = Role::where('slug', 'user')->first();
                if ($userRole) {
                    $user->roles()->attach($userRole);
                    $user->role_id = $userRole->id;
                    $user->save();
                }
                
                // =============================================
                // AGREGAR: Inicializar Freemium
                // =============================================
                $user->initializeFreemium();

        } else {

            // Si ya existe pero nunca inició con Google

            if (!$user->google_id) {

                $user->google_id = $googleUser->getId();

            }

            $user->avatar = $googleUser->getAvatar(); // POR si el usuario cambia su avatar en Google, se actualiza en nuestra base de datos

            $user->name = $googleUser->getName();  // POR si el usuario cambia su nombre en Google, se actualiza en nuestra base de datos

            $user->save();

        }

        // =============================================
        // ✅ VERIFICAR SUSPENSIÓN
        // =============================================
        if ($user->isSuspended()) {
            return redirect()->route('login')
                ->with('error', 'Tu cuenta ha sido suspendida. Contacta al administrador.');
        }

        Auth::login($user, true);

        return redirect()->route('dashboard');
    }
}