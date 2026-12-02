<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Validation\Rule; // ✅ AGREGAR

use App\Models\Role;    

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'string', 
                'lowercase', 
                'email', 
                'max:255',
                // ✅ Validación personalizada
                function ($attribute, $value, $fail) {
                    // ✅ Buscar el email incluyendo eliminados
                    $user = User::withTrashed()->where('email', $value)->first();
                    
                    if ($user) {
                        // ❌ CASO 1: Si el usuario está SUSPENDIDO (incluso si está eliminado)
                        if ($user->isSuspended()) {
                            $fail('Esta cuenta ha sido suspendida. No puedes registrarte con este correo electrónico.');
                            return;
                        }
                        
                        // ✅ CASO 2: Si el usuario está eliminado (PERO NO SUSPENDIDO)
                        if ($user->trashed()) {
                            // ✅ PERMITIR: El usuario puede registrarse de nuevo
                            // No bloqueamos, solo restauramos después
                            return;
                        }
                        
                        // ❌ CASO 3: Si el usuario está activo (NO eliminado, NO suspendido)
                        $fail('Este correo electrónico ya está registrado. Por favor, inicia sesión.');
                        return;
                    }
                },
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['required', 'accepted'], // ✅ VALIDACIÓN DEL CHECKBOX
        ], [
            'terms.required' => 'Debes aceptar los Términos de Servicio y el Aviso de Privacidad.',
            'terms.accepted' => 'Debes aceptar los Términos de Servicio y el Aviso de Privacidad.',
        ]);

        // ✅ Verificar si el usuario existía eliminado (NO suspendido)
        $existingUser = User::withTrashed()->where('email', $request->email)->first();
        
        // ✅ Si el usuario existe eliminado (y NO suspendido), restaurarlo y actualizarlo
        if ($existingUser && $existingUser->trashed()) {
            // Restaurar el usuario
            $existingUser->restore();
            
            // Actualizar datos del usuario
            $existingUser->update([
                'name' => $request->name,
                'password' => Hash::make($request->password),
                'email_verified_at' => null,
                'google_id' => null,
                'avatar' => null,
                'suspended_at' => null,
                'suspension_reason' => null,
            ]);
            
            // ✅ Asignar rol de usuario
            $userRole = Role::where('slug', 'user')->first();
            if ($userRole) {
                $existingUser->roles()->sync([$userRole->id]);
                $existingUser->role_id = $userRole->id;
                $existingUser->save();
            }
            
            // ✅ Inicializar Freemium (resetear límites)
            $existingUser->initializeFreemium();
            
            // ✅ Resetear suscripciones anteriores (si las tenía)
            // Las suscripciones anteriores ya fueron canceladas al eliminar
            
            event(new Registered($existingUser));
            
            Auth::login($existingUser);
            
            return redirect(route('dashboard', absolute: false))
                ->with('info', 'Tu cuenta ha sido reactivada. ¡Bienvenido de vuelta!');
        }

        // ✅ Si no existía, crear usuario nuevo
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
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

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
