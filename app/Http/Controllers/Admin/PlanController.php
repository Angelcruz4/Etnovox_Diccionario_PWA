<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $plans = Plan::all();
        return view('admin.planes.index', compact('plans'));
    }

    // ✅ Vista de creación
    public function create()
    {
        return view('admin.planes.create');
    }

    // ✅ Almacenar nuevo plan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                // ✅ IGNORAR REGISTROS ELIMINADOS (soft deletes)
                Rule::unique('plans', 'name')->whereNull('deleted_at'),
            ],
            'description' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:1', // ⚠️ PRECIO DEBE SER MAYOR A 0
            'voice_limit' => 'required|integer|min:0',
            'text_limit' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ], [
            // ============================================
            // ✅ MENSAJES PERSONALIZADOS PARA STORE (CREAR)
            // ============================================
            'name.required' => 'El nombre del plan es obligatorio.',
            'name.string' => 'El nombre del plan debe ser un texto válido.',
            'name.max' => 'El nombre del plan no puede tener más de 50 caracteres.',
            'name.unique' => 'El nombre "' . $request->name . '" ya está en uso. Por favor, elige otro nombre.',
            
            'description.max' => 'La descripción no puede tener más de 255 caracteres.',
            
            'price.required' => 'El precio del plan es obligatorio.',
            'price.numeric' => 'El precio debe ser un número válido.',
            'price.min' => 'El precio debe ser mayor a 0 (cero) para planes de pago.',
            
            'voice_limit.required' => 'El límite de traducciones de voz es obligatorio.',
            'voice_limit.integer' => 'El límite de voz debe ser un número entero.',
            'voice_limit.min' => 'El límite de voz no puede ser negativo. Usa 0 para ilimitado.',
            
            'text_limit.required' => 'El límite de traducciones de texto es obligatorio.',
            'text_limit.integer' => 'El límite de texto debe ser un número entero.',
            'text_limit.min' => 'El límite de texto no puede ser negativo. Usa 0 para ilimitado.',
            
            'is_active.boolean' => 'El estado del plan debe ser activo o inactivo.',
        ]);

        // Generar slug a partir del nombre
        $slug = Str::slug($validated['name']);
        
        // ✅ Verificar que el slug no exista en registros NO eliminados
        $existingSlug = Plan::where('slug', $slug)->whereNull('deleted_at')->exists();
        if ($existingSlug) {
            $slug = $slug . '-' . uniqid();
        }

        $plan = Plan::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'voice_limit' => $validated['voice_limit'],
            'text_limit' => $validated['text_limit'],
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.planes.index')
            ->with('success', 'Plan "' . $plan->name . '" creado exitosamente.');
    }

    public function edit(string $id)
    {
        $plan = Plan::findOrFail($id);
        return view('admin.planes.edit', compact('plan'));
    }

    public function update(Request $request, string $id)
    {
        $plan = Plan::findOrFail($id);
        
        // No permitir cambiar el precio del plan freemium
        if ($plan->slug === 'freemium') {
            $request->merge(['price' => 0]);
        }
        
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                // ✅ IGNORAR EL PLAN ACTUAL Y REGISTROS ELIMINADOS
                Rule::unique('plans', 'name')->whereNull('deleted_at')->ignore($plan->id),
            ],
            'description' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'voice_limit' => 'required|integer|min:0',
            'text_limit' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ], [
            // ============================================
            // ✅ MENSAJES PERSONALIZADOS PARA UPDATE (EDITAR)
            // ============================================
            'name.required' => 'El nombre del plan es obligatorio.',
            'name.string' => 'El nombre del plan debe ser un texto válido.',
            'name.max' => 'El nombre del plan no puede tener más de 50 caracteres.',
            'name.unique' => 'El nombre "' . $request->name . '" ya está en uso por otro plan. Por favor, elige otro nombre.',
            
            'description.max' => 'La descripción no puede tener más de 255 caracteres.',
            
            'price.required' => 'El precio del plan es obligatorio.',
            'price.numeric' => 'El precio debe ser un número válido.',
            'price.min' => 'El precio no puede ser negativo.',
            
            'voice_limit.required' => 'El límite de traducciones de voz es obligatorio.',
            'voice_limit.integer' => 'El límite de voz debe ser un número entero.',
            'voice_limit.min' => 'El límite de voz no puede ser negativo. Usa 0 para ilimitado.',
            
            'text_limit.required' => 'El límite de traducciones de texto es obligatorio.',
            'text_limit.integer' => 'El límite de texto debe ser un número entero.',
            'text_limit.min' => 'El límite de texto no puede ser negativo. Usa 0 para ilimitado.',
            
            'is_active.boolean' => 'El estado del plan debe ser activo o inactivo.',
        ]);
        
        // Si el plan es Freemium, siempre debe estar activo
        if ($plan->slug === 'freemium') {
            $isActive = 1; // Siempre activo
        } else {
            // Para otros planes, usar el valor del checkbox
            $isActive = $request->has('is_active') ? 1 : 0;
        }

        $plan->name = $request->name;
        $plan->description = $request->description;
        $plan->price = $request->price;
        $plan->voice_limit = $request->voice_limit;
        $plan->text_limit = $request->text_limit;
        $plan->is_active = $isActive;

        $plan->save();

        return redirect()->route('admin.planes.index')
            ->with('success', 'Plan actualizado exitosamente.');
    }

     // ✅ Eliminar plan (solo si no es protegido)
    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);

        // ❌ NO PERMITIR ELIMINAR FREEMIUM O PRO
        if ($plan->isProtected()) {
            return redirect()->route('admin.planes.index')
                ->with('error', 'No puedes eliminar el plan "' . $plan->name . '" porque es un plan base del sistema.');
        }

        // Verificar si hay suscripciones activas con este plan
        // $activeSubscriptions = $plan->subscriptions()->where('status', 'active')->count();
        
        // if ($activeSubscriptions > 0) {
        //     return redirect()->route('admin.planes.index')
        //         ->with('error', 'No puedes eliminar este plan porque tiene ' . $activeSubscriptions . ' suscripciones activas.');
        // }

        $planName = $plan->name;
        $plan->delete();

        return redirect()->route('admin.planes.index')
            ->with('success', 'Plan "' . $planName . '" eliminado exitosamente.');
    }
}