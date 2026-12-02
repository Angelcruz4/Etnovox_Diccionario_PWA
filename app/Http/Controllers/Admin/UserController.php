<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = User::query()->with('role');

        // ✅ EXCLUIR AL USUARIO ACTUAL (el admin logueado)
        $query->where('id', '!=', auth()->id());
        
        // Filtros
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }
        
        if ($request->role) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('slug', $request->role);
            });
        }
        
        if ($request->status) {
            if ($request->status === 'active') {
                // ✅ CORREGIDO: Filtrar por cualquier plan activo
                $query->whereHas('subscription', function($q) {
                    $q->where('status', 'active');
                });
            } elseif ($request->status === 'freemium') {
                $query->whereDoesntHave('subscription', function($q) {
                    $q->where('status', 'active');
                });
            } elseif ($request->status === 'suspended') {
                $query->whereNotNull('suspended_at');
            } else {
                // ✅ NUEVO: Filtrar por slug de plan específico
                $query->whereHas('subscription', function($q) use ($request) {
                    $q->where('status', 'active')
                    ->whereHas('plan', function($planQuery) use ($request) {
                        $planQuery->where('slug', $request->status);
                    });
                });
            }
        }
        
        $users = $query->latest()->paginate(20);
        $roles = Role::all();
        $planes = Plan::withTrashed()->get();
        
        return view('admin.usuarios.index', compact('users', 'roles', 'planes'));
    }

    public function show(string $id)
    {
        // ✅ No permitir ver al propio admin
        if ($id == auth()->id()) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No puedes ver tu propio perfil desde el panel de administración.');
        }

        $user = User::with(['roles', 'subscription.plan', 'transactions'])->findOrFail($id);
        $translationUsage = $user->translationUsage;
        
        return view('admin.usuarios.show', compact('user', 'translationUsage'));
    }

    public function edit(string $id)
    {
        // ✅ No permitir editar al propio admin
        if ($id == auth()->id()) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No puedes editar tu propio perfil desde el panel de administración.');
        }

        $user = User::findOrFail($id);
        $roles = Role::all();
        
        return view('admin.usuarios.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        // ✅ No permitir actualizar al propio admin
        if ($id == auth()->id()) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No puedes editar tu propio perfil desde el panel de administración.');
        }
        
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                // ✅ IGNORAR REGISTROS ELIMINADOS (soft deletes)
                Rule::unique('users', 'email')
                    ->whereNull('deleted_at')
                    ->ignore($id),
            ],
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|min:8'
        ], [
            // ============================================
            // ✅ MENSAJES PERSONALIZADOS PARA UPDATE
            // ============================================
            'name.required' => 'El nombre completo es obligatorio.',
            'name.string' => 'El nombre debe ser un texto válido.',
            'name.max' => 'El nombre no puede tener más de 255 caracteres.',
            
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido (ejemplo: usuario@dominio.com).',
            'email.unique' => 'El correo "' . $request->email . '" ya está registrado en el sistema.',
            
            'role_id.required' => 'Debes seleccionar un rol para el usuario.',
            'role_id.exists' => 'El rol seleccionado no es válido.',
            
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);
        
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id']
        ]);
        
        // Actualizar roles
        $user->roles()->sync([$validated['role_id']]);
        
        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }
        
        if (!$user->isAdmin()) {
            // Redirigir a la vista del usuario reactivado
            return redirect()->route('admin.usuarios.show', $user)
                ->with('success', 'Usuario actualizado exitosamente.');
        } else {
            // Redirigir a la lista de usuarios si es un administrador
            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Administrador actualizado exitosamente.');
        }

    }

    /**
     * SUSPENDER usuario (NO eliminar)
     */
    public function suspend(Request $request, $id)
    {

        $user = User::findOrFail($id);
        
        // No permitir suspender al propio admin
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'No puedes suspender tu propia cuenta.');
        }
        
        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);
        
        $user->suspend($request->reason);
        
        Log::info('Usuario suspendido', [
            'admin' => auth()->user()->email,
            'user' => $user->email,
            'reason' => $request->reason
        ]);
        
        if (!$user->isAdmin()) {
            // Redirigir a la vista del usuario reactivado
            return redirect()->route('admin.usuarios.show', $user)
                ->with('success', 'Usuario suspendido exitosamente.');
        } else {
            // Redirigir a la lista de usuarios si es un administrador
            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Administrador suspendido exitosamente.');
        }

    }

    /**
     * REACTIVAR usuario
     */
    public function unsuspend($id)
    {
        $user = User::findOrFail($id);

        // ✅ No permitir reactivar al propio admin (por si acaso)
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No puedes reactivar tu propia cuenta.');
        }
        
        $user->unsuspend();
        
        Log::info('Usuario reactivado', [
            'admin' => auth()->user()->email,
            'user' => $user->email
        ]);
        
        
        if (!$user->isAdmin()) {
            // Redirigir a la vista del usuario reactivado
            return redirect()->route('admin.usuarios.show', $user)
                ->with('success', 'Usuario reactivado exitosamente.');
        } else {
            // Redirigir a la lista de usuarios si es un administrador
            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Administrador reactivado exitosamente.');
        }

    }

    /**
     * ELIMINAR usuario (SOLO en casos extremos)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // No permitir eliminar al propio admin
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }
        
        // No permitir eliminar el último admin
        if ($user->isAdmin() && User::whereHas('roles', function($q) {
            $q->where('slug', 'admin');
        })->count() <= 1) {
            return redirect()->back()->with('error', 'No puedes eliminar el último administrador.');
        }
        
        // SI tiene suscripción activa, cancelar antes de eliminar
        if ($user->hasActiveSubscription()) {
            $user->subscription->cancel();
        }
        
        // Guardar logs antes de eliminar
        Log::warning('Usuario ELIMINADO', [
            'admin' => auth()->user()->email,
            'user' => $user->email,
            'user_id' => $user->id
        ]);
        
        $user->delete();
        
        return redirect()->route('admin.usuarios.index')
            ->with('warning', 'Usuario eliminado permanentemente. Esta acción no se puede deshacer.');
    }

    /**
     * RESTAURAR usuario eliminado
     */
    public function restore($id)
    {
        // ✅ Buscar solo usuarios eliminados
        $user = User::onlyTrashed()->findOrFail($id);
        
        // No permitir restaurar al propio admin
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'No puedes restaurar tu propia cuenta.');
        }
        
        $user->restore();
        
        Log::info('Usuario restaurado', [
            'admin' => auth()->user()->email,
            'user' => $user->email,
            'user_id' => $user->id
        ]);
        
        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario restaurado exitosamente.');
    }

    /**
     * CANCELAR suscripción de un usuario
     */
    public function cancelSubscription($id)
    {
        $user = User::findOrFail($id);

        // ✅ No permitir cancelar suscripción al propio admin
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No puedes cancelar tu propia suscripción desde el panel de administración.');
        }
        
        if (!$user->hasActiveSubscription()) {
            return redirect()->back()->with('error', 'El usuario no tiene una suscripción activa.');
        }
        
        $user->subscription->cancel();
        
        Log::info('Suscripción cancelada por admin', [
            'admin' => auth()->user()->email,
            'user' => $user->email
        ]);
        
        return redirect()->route('admin.usuarios.show', $user)
            ->with('success', 'Suscripción cancelada exitosamente.');
    }

    /**
     * CREAR usuario desde el admin
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                // ✅ IGNORAR REGISTROS ELIMINADOS (soft deletes)
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id'
        ], [
            // ============================================
            // ✅ MENSAJES PERSONALIZADOS PARA CREATE
            // ============================================
            'name.required' => 'El nombre completo es obligatorio.',
            'name.string' => 'El nombre debe ser un texto válido.',
            'name.max' => 'El nombre no puede tener más de 255 caracteres.',
            
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido (ejemplo: usuario@dominio.com).',
            'email.unique' => 'El correo "' . $request->email . '" ya está registrado en el sistema.',
            
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden. Verifica que ambas sean iguales.',
            
            'role_id.required' => 'Debes seleccionar un rol para el usuario.',
            'role_id.exists' => 'El rol seleccionado no es válido.',
        ]);
        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id']
        ]);
        
        $user->roles()->attach($validated['role_id']);
        
        $user->initializeFreemium();

        if (!$user->isAdmin()) {
            Log::info('Usuario normal creado desde admin con Freemium', [
                'admin' => auth()->user()->email,
                'user' => $user->email
            ]);
            return redirect()->route('admin.usuarios.show', $user)
                ->with('success', 'Usuario creado exitosamente.');
        } else {
            Log::info('Administrador creado desde admin (sin Freemium)', [
                'admin' => auth()->user()->email,
                'user' => $user->email
            ]);
            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Administrador creado exitosamente.');
        }
        
   
    }

    public function toggleSubscription($id)
    {
        $user = User::findOrFail($id);
        $subscription = $user->subscription;
        
        if ($subscription) {
            if ($subscription->status === 'active') {
                $subscription->cancel();
                $message = 'Suscripción cancelada exitosamente.';
            } else {
                $subscription->activate();
                $message = 'Suscripción activada exitosamente.';
            }
        } else {
            return redirect()->back()->with('error', 'El usuario no tiene una suscripción.');
        }
        
        return redirect()->back()->with('success', $message);
    }
}