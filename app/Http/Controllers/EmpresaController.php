<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmpresaController extends Controller
{
    /**
     * Mostrar listado de empresas
     */
    public function index(Request $request)
    {
        $query = Empresa::query();
        
        // Búsqueda
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nombre', 'like', "%{$search}%");
        }
        
        $empresas = $query->orderBy('nombre')->paginate(15);
        
        return view('empresas.index', compact('empresas'));
    }

    /**
     * Mostrar formulario para crear empresa
     */
    public function create()
    {
        return view('empresas.create');
    }

    /**
     * Guardar nueva empresa (formulario tradicional)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                'unique:empresas,nombre',
                'regex:/^[A-Z0-9Ñ\s\.\,\-]+$/i'
            ],
        ], [
            'nombre.required' => 'El nombre de la empresa es obligatorio.',
            'nombre.unique' => 'Esta empresa ya está registrada en el sistema.',
            'nombre.regex' => 'El nombre solo puede contener letras, números, puntos, comas y guiones.',
            'nombre.max' => 'El nombre no puede exceder 255 caracteres.',
        ]);

        try {
            DB::beginTransaction();
            
            $empresa = Empresa::create([
                'nombre' => strtoupper(trim($validated['nombre']))
            ]);
            
            DB::commit();

            return redirect()->route('empresas.index')
                ->with('success', " Empresa <strong>{$empresa->nombre}</strong> registrada exitosamente.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar la empresa. Por favor, intente nuevamente.')
                ->withInput();
        }
    }

    /**
     * Mostrar detalles de una empresa
     */
    public function show(Empresa $empresa)
    {
        $empresa->load('registros');
        return view('empresas.show', compact('empresa'));
    }

    /**
     * Mostrar formulario para editar empresa
     */
    public function edit(Empresa $empresa)
    {
        return view('empresas.edit', compact('empresa'));
    }

    /**
     * Actualizar empresa existente
     */
    public function update(Request $request, Empresa $empresa)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('empresas', 'nombre')->ignore($empresa->id),
                'regex:/^[A-Z0-9Ñ\s\.\,\-]+$/i'
            ],
        ], [
            'nombre.required' => 'El nombre de la empresa es obligatorio.',
            'nombre.unique' => 'Ya existe otra empresa con ese nombre.',
            'nombre.regex' => 'El nombre solo puede contener letras, números, puntos, comas y guiones.',
        ]);

        try {
            DB::beginTransaction();
            
            $empresa->update([
                'nombre' => strtoupper(trim($validated['nombre']))
            ]);
            
            DB::commit();

            return redirect()->route('empresas.index')
                ->with('success', "Empresa <strong>{$empresa->nombre}</strong> actualizada exitosamente.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', ' Error al actualizar la empresa.')
                ->withInput();
        }
    }

    /**
     * Eliminar empresa
     */
    public function destroy(Empresa $empresa)
    {
        // Verificar si tiene contratos relacionados
        if ($empresa->registros()->count() > 0) {
            return back()->with('error', '❌ No se puede eliminar la empresa porque tiene contratos asociados.');
        }

        try {
            DB::beginTransaction();
            $nombre = $empresa->nombre;
            $empresa->delete();
            DB::commit();

            return redirect()->route('empresas.index')
                ->with('success', "✅ Empresa <strong>{$nombre}</strong> eliminada correctamente.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Error al eliminar la empresa.');
        }
    }

    /**
     *  CREAR EMPRESA VÍA AJAX (Para Tom Select en formulario de contratos)
     * Este método se usa cuando el usuario escribe una empresa nueva
     * directamente en el formulario de contratos
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function crearAjax(Request $request)
    {
        try {
            // Validar los datos
            $validated = $request->validate([
                'nombre' => [
                    'required',
                    'string',
                    'max:255',
                    'unique:empresas,nombre',
                    'regex:/^[A-Z0-9Ñ\s\.\,\-]+$/i'
                ],
            ], [
                'nombre.required' => 'El nombre de la empresa es obligatorio.',
                'nombre.unique' => 'Esta empresa ya está registrada en el sistema.',
                'nombre.regex' => 'El nombre solo puede contener letras, números, puntos, comas y guiones.',
                'nombre.max' => 'El nombre no puede exceder 255 caracteres.',
            ]);

            DB::beginTransaction();
            
            // Crear la empresa
            $empresa = Empresa::create([
                'nombre' => strtoupper(trim($validated['nombre']))
            ]);

            DB::commit();

            // Retornar respuesta exitosa con la estructura esperada por el JavaScript
            return response()->json([
                'success' => true,
                'id' => $empresa->id,
                'nombre' => $empresa->nombre,
                'message' => 'Empresa creada exitosamente'
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            
            // Retornar errores de validación
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first('nombre'),
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log del error para debugging
            \Log::error('Error al crear empresa vía AJAX: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la empresa. Por favor, intente nuevamente.'
            ], 500);
        }
    }

    /**
     * BUSCAR EMPRESAS VÍA AJAX (Para autocompletado)
     * Opcional: para búsqueda en tiempo real
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function buscarAjax(Request $request)
    {
        try {
            $query = $request->get('query', '');
            
            // Validar longitud mínima
            if (strlen($query) < 2) {
                return response()->json([]);
            }
            
            // Buscar empresas
            $empresas = Empresa::where('nombre', 'like', "%{$query}%")
                ->orderBy('nombre')
                ->limit(10)
                ->get()
                ->map(function($empresa) {
                    return [
                        'id' => $empresa->id,
                        'nombre' => $empresa->nombre,
                        'text' => $empresa->nombre // Para compatibilidad con TomSelect
                    ];
                });
            
            return response()->json($empresas);

        } catch (\Exception $e) {
            \Log::error('Error al buscar empresas: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar empresas'
            ], 500);
        }
    }

    /**
     *  OBTENER TODAS LAS EMPRESAS VÍA AJAX (Para TomSelect)
     * Útil para cargar todas las empresas al iniciar el formulario
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function obtenerTodasAjax()
    {
        try {
            $empresas = Empresa::orderBy('nombre')
                ->get()
                ->map(function($empresa) {
                    return [
                        'id' => $empresa->id,
                        'nombre' => $empresa->nombre,
                        'text' => $empresa->nombre // Para compatibilidad con TomSelect
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $empresas
            ]);

        } catch (\Exception $e) {
            \Log::error('Error al obtener empresas: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las empresas'
            ], 500);
        }
    }

    /**
     * VERIFICAR SI EXISTE LA EMPRESA VÍA AJAX
     * Útil para validar antes de crear
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verificarExistenciaAjax(Request $request)
    {
        try {
            $nombre = strtoupper(trim($request->get('nombre', '')));
            
            if (empty($nombre)) {
                return response()->json([
                    'existe' => false,
                    'message' => 'Nombre no proporcionado'
                ]);
            }
            
            $empresa = Empresa::where('nombre', $nombre)->first();
            
            return response()->json([
                'existe' => $empresa !== null,
                'empresa' => $empresa ? [
                    'id' => $empresa->id,
                    'nombre' => $empresa->nombre
                ] : null
            ]);

        } catch (\Exception $e) {
            \Log::error('Error al verificar empresa: ' . $e->getMessage());
            
            return response()->json([
                'existe' => false,
                'message' => 'Error al verificar la empresa'
            ], 500);
        }
    }
}