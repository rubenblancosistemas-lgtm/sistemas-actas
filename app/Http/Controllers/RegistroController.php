<?php

namespace App\Http\Controllers;

use App\Models\Registro;
use App\Models\Empresa;
use App\Models\TipoContrato;
use App\Models\Acta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistroController extends Controller
{
    public function index(Request $request)
    {
    $query = Registro::with(['empresa', 'tipoContrato', 'actas']);
    
    // 1. Aplicar Filtros para la Tabla
    if ($request->filled('tipo')) {
        $query->where('tipo_contrato_id', $request->tipo);
    }
    
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('numero_contrato', 'like', "%{$search}%")
              ->orWhere('codigo_identificacion', 'like', "%{$search}%")
              ->orWhere('objeto_proyecto', 'like', "%{$search}%")
              ->orWhereHas('empresa', function($q) use ($search) {
                  $q->where('nombre', 'like', "%{$search}%");
              });
        });
    }
    
    $registros = $query->latest()->paginate(15);
    $tipos = TipoContrato::withCount('registros')->get();
    
    // 2. CÁLCULO DE ESTADÍSTICAS DINÁMICAS (Según el filtro activo)
    $tipoActivo = $request->filled('tipo') ? $request->tipo : null;
    
    // Creamos una consulta base para las estadísticas
    $statsQuery = Registro::query();
    if ($tipoActivo) {
        $statsQuery->where('tipo_contrato_id', $tipoActivo);
    }
    
    // Calculamos los datos
    $stats = [
        'total' => $statsQuery->count(), // Total contratos del tipo seleccionado
        'monto' => $statsQuery->sum('monto'), // Suma de dinero del tipo seleccionado
        
        // Para las actas, verificamos que pertenezcan a contratos del tipo seleccionado
        'actas' => Acta::whereHas('registro', function ($q) use ($tipoActivo) {
            if ($tipoActivo) {
                $q->where('tipo_contrato_id', $tipoActivo);
            }
        })->count()
    ];

    // Enviamos $stats a la vista
    return view('registros.index', compact('registros', 'tipos', 'stats'));
    }

    public function create()
    {
        $empresas = Empresa::orderBy('nombre')->get();
        $tipos = TipoContrato::orderBy('nombre')->get();
        return view('registros.create', compact('empresas', 'tipos'));
    }

    public function store(Request $request)
    {
        // Validaciones estrictas y personalizadas
        $validated = $request->validate([
            'numero_contrato' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Z0-9\/\-\.\s\°]+$/i'
            ],
            'codigo_identificacion' => [
                'required',
                'string',
                'max:100',
                'unique:registros,codigo_identificacion,' . ($registro->id ?? null),
                'regex:/^[A-Z0-9\/\-\.\s]+$/i'
            ],
            'objeto_proyecto' => [
                'required',
                'string',
                'max:500',
                'regex:/^[A-Za-z0-9\s\.\,\(\)\:\-]+$/i'
            ],
            'monto' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999999.99'
            ],
            'al_contrato' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Z0-9Ñ\s\/\-\.\,\(\)\:\º°]+$/i'
            ],
            'empresa_id' => 'required|exists:empresas,id',
            'tipo_contrato_id' => 'required|exists:tipos_contrato,id',
        ], [
            // Mensajes personalizados en español
            'numero_contrato.required' => 'El número de contrato es obligatorio.',
            'numero_contrato.regex' => 'Formato inválido. Use solo letras, números, guiones, puntos y barras.',
            'codigo_identificacion.required' => 'El código de identificación es obligatorio.',
            'codigo_identificacion.unique' => 'Este código de identificación ya está registrado en el sistema.',
            'codigo_identificacion.regex' => 'Formato inválido. Use solo letras, números, guiones, puntos y barras.',
            'objeto_proyecto.required' => 'El objeto/proyecto es obligatorio.',
            'objeto_proyecto.regex' => 'El objeto solo puede contener letras, números, puntos, comas, paréntesis y guiones.',
            'monto.required' => 'El monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser un número válido.',
            'monto.min' => 'El monto debe ser mayor a cero.',
            'monto.max' => 'El monto no puede exceder 999,999,999.99 Bs.',
            'al_contrato.regex' => 'Este campo solo puede contener letras, números, guiones y barras.',
            'empresa_id.required' => 'Debe seleccionar una empresa.',
            'empresa_id.exists' => 'La empresa seleccionada no es válida.',
            'tipo_contrato_id.required' => 'Debe seleccionar un tipo de contrato.',
            'tipo_contrato_id.exists' => 'El tipo de contrato seleccionado no es válido.',
        ]);

        // Convertir a mayúsculas antes de guardar
        $validated['numero_contrato'] = strtoupper(trim($validated['numero_contrato']));
        $validated['codigo_identificacion'] = strtoupper(trim($validated['codigo_identificacion']));
        $validated['objeto_proyecto'] = strtoupper(trim($validated['objeto_proyecto']));
        $validated['al_contrato'] = strtoupper(trim($validated['al_contrato'] ?? ''));

        try {
            DB::beginTransaction();
            $registro = Registro::create($validated);
            DB::commit();

            return redirect()->route('registros.index')
                ->with('success', "✅ Contrato <strong>{$registro->numero_contrato}</strong> registrado exitosamente.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Error al registrar el contrato. Por favor, intente nuevamente.')
                ->withInput();
        }
    }

    public function show(Registro $registro)
    {
        $registro->load(['empresa', 'tipoContrato', 'actas']);
        return view('registros.show', compact('registro'));
    }

    public function edit(Registro $registro)
    {
        $empresas = Empresa::orderBy('nombre')->get();
        $tipos = TipoContrato::orderBy('nombre')->get();
        return view('registros.edit', compact('registro', 'empresas', 'tipos'));
    }

    public function update(Request $request, Registro $registro)
    {
        $validated = $request->validate([
            'numero_contrato' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Z0-9\/\-\.\s\°]+$/i'
            ],
            'codigo_identificacion' => [
                'required',
                'string',
                'max:150',
                'unique:registros,codigo_identificacion,' . ($registro->id ?? null),
                'regex:/^[A-Z0-9\/\-]+$/i'
            ],
            'objeto_proyecto' => [
                'required',
                'string',
                'max:500',
                'regex:/^[A-Za-z0-9\s\.\,\(\)\:\-]+$/i'
            ],
            'monto' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999999.99'
            ],
            'al_contrato' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Z0-9Ñ\s\/\-\.\,\(\)\:\º°]+$/i'
            ],
            'empresa_id' => 'required|exists:empresas,id',
            'tipo_contrato_id' => 'required|exists:tipos_contrato,id',
        ], [
            'numero_contrato.required' => 'El número de contrato es obligatorio.',
            'numero_contrato.regex' => 'El número de contrato solo puede contener letras, números, guiones y barras.',
            'codigo_identificacion.required' => 'El código de identificación es obligatorio.',
            'codigo_identificacion.unique' => 'Este código de identificación ya está registrado.',
            'codigo_identificacion.regex' => 'El código solo puede contener letras, números, guiones y barras.',
            'objeto_proyecto.required' => 'El objeto/proyecto es obligatorio.',
            'objeto_proyecto.regex' => 'El objeto solo puede contener letras, números, puntos, comas, paréntesis y guiones.',
            'monto.required' => 'El monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser un número válido.',
            'monto.min' => 'El monto debe ser mayor a cero.',
            'empresa_id.required' => 'Debe seleccionar una empresa.',
            'tipo_contrato_id.required' => 'Debe seleccionar un tipo de contrato.',
        ]);

        // Convertir a mayúsculas
        $validated['numero_contrato'] = strtoupper(trim($validated['numero_contrato']));
        $validated['codigo_identificacion'] = strtoupper(trim($validated['codigo_identificacion']));
        $validated['objeto_proyecto'] = strtoupper(trim($validated['objeto_proyecto']));
        $validated['al_contrato'] = strtoupper(trim($validated['al_contrato'] ?? ''));

        try {
            DB::beginTransaction();
            $registro->update($validated);
            DB::commit();

            return redirect()->route('registros.index')
                ->with('success', "✅ Contrato <strong>{$registro->numero_contrato}</strong> actualizado exitosamente.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Error al actualizar el contrato.')
                ->withInput();
        }
    }

    public function destroy(Registro $registro)
    {
        try {
            DB::beginTransaction();
            $numero = $registro->numero_contrato;
            $registro->delete();
            DB::commit();

            return redirect()->route('registros.index')
                ->with('success', "✅ Contrato <strong>{$numero}</strong> eliminado correctamente.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ No se puede eliminar el contrato porque tiene registros relacionados (actas).');
        }
    }

    // BUSACDOR: METODO AJAX EN TIEMPO REAL 
    public function buscarAjax(Request $request)
    {
    $query = $request->get('query');
    $tipo = $request->get('tipo');
    
    if (strlen($query) < 2) {
        return response()->json([]);
    }
    
    $registros = Registro::with('empresa')
        ->where(function($q) use ($query) {
            $q->where('numero_contrato', 'like', "%{$query}%")
              ->orWhere('codigo_identificacion', 'like', "%{$query}%")
              ->orWhere('objeto_proyecto', 'like', "%{$query}%")
              ->orWhereHas('empresa', function($q) use ($query) {
                  $q->where('nombre', 'like', "%{$query}%");
              });
        });
    
    // Filtrar por tipo si existe
    if ($tipo) {
        $registros->where('tipo_contrato_id', $tipo);
    }
    
    $resultados = $registros->limit(10)->get()->map(function($registro) {
        return [
            'id' => $registro->id,
            'numero_contrato' => $registro->numero_contrato,
            'codigo_identificacion' => $registro->codigo_identificacion,
            'empresa_nombre' => $registro->empresa->nombre,
        ];
    });
    
    return response()->json($resultados);
    }
}