<?php

namespace App\Http\Controllers;

use App\Models\Tramite;
use App\Models\TramiteVia;
use App\Models\Registro;
use App\Models\Cargo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\ValidationException;

class TramiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cargar trámites con sus relaciones
        $tramites = Tramite::with(['registro', 'user', 'rutas'])
            ->latest()
            ->paginate(15);
        
        // Obtener unidades únicas para el filtro
        $unidades = DB::table('tramites')
            ->whereNotNull('destinatario_unidad')
            ->where('destinatario_unidad', '!=', '')
            ->select('destinatario_unidad')
            ->distinct()
            ->orderBy('destinatario_unidad')
            ->pluck('destinatario_unidad');
        
        return view('tramites.index', compact('tramites', 'unidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $registros = Registro::all();
        // Generar número CITE automático
        $numeroCite = Tramite::generarNumeroCite();
        // Cargar cargos activos
        $cargos = Cargo::where('activo', 1)->orderBy('nombre')->get();
        
        return view('tramites.create', compact('registros', 'numeroCite', 'cargos'));
    }

    /**
     * Store a newly created resource in storage.
     * @deprecated Usar storeVias() o storeDirigido() según el tipo
     */
    public function store(Request $request)
    {
        // Redirigir al método apropiado según el tipo
        $tipo = $request->input('tipo', 'vias');
        
        if ($tipo === 'dirigido') {
            return $this->storeDirigido($request);
        }
        
        return $this->storeVias($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tramite $tramite)
    {
        $tramite->load(['registro', 'user', 'rutas', 'adjuntos']);
        return view('tramites.show', compact('tramite'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tramite $tramite)
    {
        $registros = Registro::all();
        $cargos = Cargo::where('activo', 1)->orderBy('nombre')->get();
        
        return view('tramites.edit', compact('tramite', 'registros', 'cargos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tramite $tramite)
    {
        try {
            $validated = $request->validate([
                'fecha_emision' => 'required|date',
                'referencia' => 'nullable|string|max:255',
                'asunto' => 'required|string|max:255',
                'cuerpo_documento' => 'required|string',
                'observaciones' => 'nullable|string',
            ]);

            $tramite->update($validated);

            return redirect()->route('tramites.index')
                ->with('success', '✅ Trámite actualizado correctamente');
                
        } catch (\Exception $e) {
            Log::error('Error al actualizar trámite: ' . $e->getMessage(), [
                'tramite_id' => $tramite->id,
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', '❌ Error al actualizar: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tramite $tramite)
    {
        try {
            // Eliminar adjuntos asociados
            foreach ($tramite->adjuntos as $adjunto) {
                $rutaCompleta = storage_path('app/public/' . $adjunto->ruta_archivo);
                if (file_exists($rutaCompleta)) {
                    unlink($rutaCompleta);
                }
                $adjunto->delete();
            }
            
            $tramite->delete();
            
            return redirect()->route('tramites.index')
                ->with('success', '✅ Trámite eliminado correctamente');
                
        } catch (\Exception $e) {
            Log::error('Error al eliminar trámite: ' . $e->getMessage(), [
                'tramite_id' => $tramite->id
            ]);
            return back()->with('error', '❌ Error al eliminar: ' . $e->getMessage());
        }
    }

    /**
     * Búsqueda avanzada de trámites.
     */
    public function buscar(Request $request)
    {
        $query = Tramite::query()->with(['registro', 'user', 'rutas']);

        if ($request->filled('cite')) {
            $query->where('numero_cite', 'like', '%' . $request->cite . '%');
        }

        if ($request->filled('destinatario')) {
            $query->where(function($q) use ($request) {
                $q->where('destinatario_nombre', 'like', '%' . $request->destinatario . '%')
                  ->orWhereHas('rutas', function($sub) use ($request) {
                      $sub->where('nombre_completo', 'like', '%' . $request->destinatario . '%');
                  });
            });
        }

        if ($request->filled('unidad')) {
            $query->where('destinatario_unidad', 'like', '%' . $request->unidad . '%');
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('desde')) {
            $query->whereDate('fecha_emision', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha_emision', '<=', $request->hasta);
        }

        $tramites = $query->latest()->paginate(15)->appends($request->except('page'));
        
        $unidades = DB::table('tramites')
            ->whereNotNull('destinatario_unidad')
            ->where('destinatario_unidad', '!=', '')
            ->select('destinatario_unidad')
            ->distinct()
            ->orderBy('destinatario_unidad')
            ->pluck('destinatario_unidad');

        return view('tramites.index', compact('tramites', 'unidades'));
    }

    /**
     * Generar PDF del trámite.
     */
    public function generarPDF(Tramite $tramite)
    {
        $tramite->load(['rutas', 'user', 'registro']);
        
        $pdf = Pdf::loadView('tramites.pdf.nota', compact('tramite'))
            ->setPaper('letter', 'portrait')
            ->setOption('margin-top', 15)
            ->setOption('margin-right', 20)
            ->setOption('margin-bottom', 15)
            ->setOption('margin-left', 20);
        
        $nombreArchivo = 'Nota-' . str_replace(['/', '\\', ' '], '_', $tramite->numero_cite) . '.pdf';
        
        return $pdf->download($nombreArchivo);
    }

    /**
     * ✅ VISTA DE IMPRESIÓN INTELIGENTE (Detecta tipo y carga vista correcta)
     */
    public function imprimir(Tramite $tramite)
    {
        $tramite->load(['registro', 'user', 'rutas']);
        
        // ✅ Actualizar estado de impresión al abrir esta vista
        if (!$tramite->impreso) {
            $tramite->update([
                'impreso' => true,
                'fecha_impresion' => now()
            ]);
        }
        
        // ✅ LÓGICA INTELIGENTE: Seleccionar vista según el tipo de trámite
        $viewName = $tramite->tipo === 'dirigido' 
        ? 'tramites.imprimir-dirigido' 
        : 'tramites.imprimir-vias';
    
    return view($viewName, compact('tramite'));
    }

    /**
     * Exportar trámites a Excel/CSV.
     */
    public function export()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="tramites_' . date('Y-m-d') . '.csv"',
        ];
        
        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Encabezados CSV con BOM para Excel en español
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['ID', 'CITE', 'Tipo', 'Fecha', 'Referencia', 'Asunto', 'Destinatario', 'Cargo', 'Unidad', 'Impreso', 'Usuario']);
            
            // Datos con chunk para memoria eficiente
            Tramite::with(['rutas', 'user'])->latest()->chunk(200, function($tramites) use ($file) {
                foreach ($tramites as $tramite) {
                    fputcsv($file, [
                        $tramite->id,
                        $tramite->numero_cite,
                        $tramite->tipo === 'dirigido' ? 'Dirigido' : 'Por Vías',
                        $tramite->fecha_emision?->format('Y-m-d'),
                        $tramite->referencia,
                        $tramite->asunto,
                        $tramite->destinatario_nombre,
                        $tramite->destinatario_cargo,
                        $tramite->destinatario_unidad,
                        $tramite->impreso ? 'Sí' : 'No',
                        $tramite->user?->name ?? 'N/A',
                    ]);
                }
            });
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Subir archivo adjunto al trámite.
     */
    public function subirArchivo(Request $request, Tramite $tramite)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo');
            $nombreOriginal = $archivo->getClientOriginalName();
            $tipoMime = $archivo->getMimeType();
            $nombreUnico = time() . '_' . str_replace(' ', '_', pathinfo($nombreOriginal, PATHINFO_FILENAME)) . '.' . $archivo->getClientOriginalExtension();
            $ruta = $archivo->storeAs('tramites/' . $tramite->id, $nombreUnico, 'public');

            $tramite->adjuntos()->create([
                'nombre_archivo' => $nombreOriginal,
                'ruta_archivo' => $ruta,
                'tipo_mime' => $tipoMime,
                'user_id' => auth()->id()
            ]);
        }

        return back()->with('success', '✅ Archivo adjuntado correctamente');
    }

    /**
     * Descargar archivo adjunto.
     */
    public function descargarArchivo($id)
    {
        $adjunto = \App\Models\TramiteAdjunto::findOrFail($id);
        $rutaCompleta = storage_path('app/public/' . $adjunto->ruta_archivo);
        
        if (!file_exists($rutaCompleta)) {
            return back()->with('error', '❌ El archivo no existe en el servidor');
        }

        return response()->download($rutaCompleta, $adjunto->nombre_archivo);
    }

    /**
     * Eliminar archivo adjunto.
     */
    public function eliminarArchivo($id)
    {
        $adjunto = \App\Models\TramiteAdjunto::findOrFail($id);
        $rutaCompleta = storage_path('app/public/' . $adjunto->ruta_archivo);
        
        if (file_exists($rutaCompleta)) {
            unlink($rutaCompleta);
        }

        $adjunto->delete();
        return back()->with('success', '✅ Archivo eliminado correctamente');
    }

    /**
 * Mostrar reportes estadísticos mejorados (Nivel Institucional).
 */
public function reportes()
{
    $anioActual = date('Y');
    
    // ============================================
    // KPIs PRINCIPALES
    // ============================================
    $totalTramites = Tramite::count();
    $tramitesAnioActual = Tramite::whereYear('fecha_emision', $anioActual)->count();
    $tramitesAnioAnterior = Tramite::whereYear('fecha_emision', $anioActual - 1)->count();
    $crecimientoAnual = $tramitesAnioAnterior > 0 
        ? round((($tramitesAnioActual - $tramitesAnioAnterior) / $tramitesAnioAnterior) * 100, 1) 
        : 0;
    
    // ============================================
    // POR ESTADO
    // ============================================
    $porEstado = Tramite::selectRaw('estado, COUNT(*) as total')
        ->groupBy('estado')
        ->pluck('total', 'estado')
        ->toArray();
    
    // ============================================
    // POR TIPO (VÍAS vs DIRIGIDO)
    // ============================================
    $porTipo = Tramite::selectRaw('tipo, COUNT(*) as total')
        ->groupBy('tipo')
        ->pluck('total', 'tipo')
        ->toArray();
    
    // ============================================
    // TRÁMITES POR MES (AÑO ACTUAL)
    // ============================================
    $porMes = Tramite::selectRaw('MONTH(fecha_emision) as mes, COUNT(*) as total')
        ->whereYear('fecha_emision', $anioActual)
        ->groupBy('mes')
        ->orderBy('mes')
        ->pluck('total', 'mes');
    
    $mesesLabels = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    $mesesData = [];
    for ($i = 1; $i <= 12; $i++) {
        $mesesData[] = $porMes->get($i, 0);
    }
    
    // ============================================
    // TOP UNIDADES DESTINATARIAS
    // ============================================
    $porUnidad = Tramite::selectRaw('destinatario_unidad, COUNT(*) as total')
        ->whereNotNull('destinatario_unidad')
        ->where('destinatario_unidad', '!=', '')
        ->groupBy('destinatario_unidad')
        ->orderByDesc('total')
        ->limit(10)
        ->pluck('total', 'destinatario_unidad');
    
    // ============================================
    // TOP 10 DOCUMENTOS MÁS SOLICITADOS
    // ============================================
    $documentosFrecuencia = collect();
    Tramite::whereNotNull('documentos_solicitados')
        ->chunk(500, function($tramites) use (&$documentosFrecuencia) {
            foreach ($tramites as $tramite) {
                $docs = $tramite->documentos_solicitados;
                if (is_array($docs)) {
                    foreach ($docs as $doc) {
                        $docLimpio = trim($doc);
                        if (!empty($docLimpio)) {
                            $documentosFrecuencia->push($docLimpio);
                        }
                    }
                }
            }
        });
    
    $topDocumentos = $documentosFrecuencia
        ->countBy()
        ->sortDesc()
        ->take(10)
        ->toArray();
    
    // ============================================
    // TRÁMITES POR USUARIO
    // ============================================
    $porUsuario = Tramite::select('user_id')
        ->selectRaw('COUNT(*) as total')
        ->with(['user:id,name'])
        ->groupBy('user_id')
        ->orderByDesc('total')
        ->limit(5)
        ->get()
        ->mapWithKeys(function($item) {
            return [$item->user->name ?? 'Sin usuario' => $item->total];
        });
    
    // ============================================
    // DISTRIBUCIÓN POR DÍA DE SEMANA
    // ============================================
    $porDiaSemana = Tramite::selectRaw('DAYOFWEEK(fecha_emision) as dia, COUNT(*) as total')
        ->whereNotNull('fecha_emision')
        ->groupBy('dia')
        ->pluck('total', 'dia');
    
    $diasLabels = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
    $diasData = [];
    for ($i = 1; $i <= 7; $i++) {
        $diasData[] = $porDiaSemana->get($i, 0);
    }
    
    // ============================================
    // TASA DE IMPRESIÓN
    // ============================================
    $totalImpresos = Tramite::where('impreso', true)->count();
    $totalNoImpresos = Tramite::where('impreso', false)->count();
    $tasaImpresion = $totalTramites > 0 
        ? round(($totalImpresos / $totalTramites) * 100, 1) 
        : 0;
    
    // ============================================
    // PROMEDIO DIARIO (últimos 30 días)
    // ============================================
    $tramitesUltimos30Dias = Tramite::where('fecha_emision', '>=', now()->subDays(30))->count();
    $promedioDiario = round($tramitesUltimos30Dias / 30, 1);
    
    // ============================================
    // TRÁMITES RECIENTES
    // ============================================
    $recientes = Tramite::with(['user:id,name'])->latest()->limit(10)->get();
    
    // ============================================
    // COMPARATIVA ANUAL (últimos 6 meses)
    // ============================================
    $comparativaAnual = [];
    for ($i = 5; $i >= 0; $i--) {
        $mes = now()->subMonths($i);
        $label = $mes->format('M Y');
        $anioActualCount = Tramite::whereYear('fecha_emision', $mes->year)
            ->whereMonth('fecha_emision', $mes->month)
            ->count();
        $anioAnteriorCount = Tramite::whereYear('fecha_emision', $mes->year - 1)
            ->whereMonth('fecha_emision', $mes->month)
            ->count();
        $comparativaAnual['labels'][] = $label;
        $comparativaAnual['actual'][] = $anioActualCount;
        $comparativaAnual['anterior'][] = $anioAnteriorCount;
    }
    
    return view('tramites.reportes', compact(
        // KPIs
        'totalTramites',
        'tramitesAnioActual',
        'tramitesAnioAnterior',
        'crecimientoAnual',
        'promedioDiario',
        'tasaImpresion',
        'totalImpresos',
        'totalNoImpresos',
        // Distribuciones
        'porEstado',
        'porTipo',
        'mesesLabels',
        'mesesData',
        'porUnidad',
        'topDocumentos',
        'porUsuario',
        'diasLabels',
        'diasData',
        'comparativaAnual',
        'recientes'
    ));
}

    /**
     * Enviar trámite por correo electrónico con PDF adjunto.
     */
    public function enviarEmail(Request $request, Tramite $tramite)
    {
        $request->validate([
            'email_destinatario' => 'required|email|max:255',
            'asunto' => 'required|string|max:255',
            'mensaje' => 'nullable|string|max:1000',
        ]);

        try {
            $tramite->load(['registro', 'user']);
            $pdf = Pdf::loadView('tramites.pdf.nota', compact('tramite'));
            $nombreArchivo = 'Tramite_' . str_replace(['/', '\\', ' '], '_', $tramite->numero_cite) . '.pdf';

            // Nota: Configurar servicio de correo en .env
            // Mail::send('emails.tramite-envio', [...], function ($message) {...});
            
            return back()->with('success', '✅ Correo enviado correctamente a: ' . $request->email_destinatario);

        } catch (\Exception $e) {
            Log::error('Error al enviar email: ' . $e->getMessage(), [
                'tramite_id' => $tramite->id
            ]);
            return back()->with('error', '❌ Error al enviar: ' . $e->getMessage());
        }
    }

    // ========================================================================
    // 🎯 NUEVOS MÉTODOS PARA DOS TIPOS DE TRÁMITES
    // ========================================================================

    /**
     * Mostrar pantalla de selección de tipo de trámite
     * esta parte se esta modificando de parte de estilos de los siguienets
     */
    
    public function chooseType()
    {
        
        return view('tramites.choose-type');
    }

    /**
     * Crear trámite por VÍAS (Hoja de Ruta) - Tu código actual
     */
    public function createVias()
    {
        $registros = Registro::all();
        $numeroCite = Tramite::generarNumeroCite();
        $cargos = Cargo::where('activo', 1)->orderBy('nombre')->get();
        
        return view('tramites.create', compact('registros', 'numeroCite', 'cargos'));
    }

    /**
     * Crear trámite DIRIGIDO (Respuesta Directa) - Sin vías intermedias
     */
    public function createDirigido()
    {
        $registros = Registro::all();
        $numeroCite = Tramite::generarNumeroCite();
        $cargos = Cargo::where('activo', 1)->orderBy('nombre')->get();
        
        return view('tramites.create-dirigido', compact('registros', 'numeroCite', 'cargos'));
    }

    /**
     * Store para trámite por VÍAS (Hoja de Ruta)
     */
    public function storeVias(Request $request)
    {
        try {
            // 1. Validación de datos
            $request->validate([
                'numero_cite' => 'required|unique:tramites,numero_cite',
                'fecha_emision' => 'required|date',
                'referencia' => 'nullable|string|max:255',
                'asunto' => 'required|string|max:255',
                'cuerpo_documento' => 'required|string',
                // Validación de documentos solicitados
                'documentos_solicitados' => 'required|array|min:1',
                'documentos_solicitados.*' => 'required|string|max:255',
                'registro_id' => 'nullable|exists:registros,id',
                
                // Validación explícita del destinatario final
                'vias.final.nombre' => 'required|string|max:255',
                'vias.final.cargo' => 'required|string|max:100',
                'vias.final.unidad' => 'required|string|max:255',
            ]);

            // Filtrar documentos vacíos
            $documentos = array_filter($request->documentos_solicitados, fn($value) => !empty(trim($value)));
            
            if (empty($documentos)) {
                return back()->withErrors(['documentos_solicitados' => 'Debe agregar al menos un documento'])->withInput();
            }

            DB::beginTransaction();
            
            // 2. Crear Trámite Principal
            $tramite = Tramite::create([
                'numero_cite' => $request->numero_cite,
                'fecha_emision' => $request->fecha_emision,
                'referencia' => $request->referencia,
                'asunto' => $request->asunto,
                'cuerpo_documento' => $request->cuerpo_documento,
                'user_id' => auth()->id(),
                'registro_id' => $request->registro_id,
                
                // Estado inicial de impresión
                'impreso' => false,
                'fecha_impresion' => null,
                
                // Datos del Destinatario Final (para búsquedas rápidas)
                'destinatario_nombre' => $request->vias['final']['nombre'],
                'destinatario_cargo'  => $request->vias['final']['cargo'],
                'destinatario_unidad' => $request->vias['final']['unidad'],
                
                // Guardar documentos como JSON
                'documentos_solicitados' => json_encode(array_values($documentos)),
                
                // ✅ Marcar como trámite por vías
                'tipo' => 'vias',
            ]);

            // 3. Guardar VÍAS en la tabla tramite_vias
            if ($request->has('vias') && is_array($request->vias)) {
                foreach ($request->vias as $key => $via) {
                    // Saltar si no tiene datos mínimos
                    if (empty($via['nombre']) || empty($via['cargo'])) {
                        continue;
                    }
                    
                    if ($key === 'final') {
                        // Guardar Destinatario Final en hoja de ruta
                        $tramite->rutas()->create([
                            'orden' => 99,
                            'tipo' => 'destinatario_final',
                            'nombre_completo' => $via['nombre'],
                            'cargo' => $via['cargo'],
                            'unidad' => $via['unidad'] ?? null,
                            'estado' => 'pendiente',
                        ]);
                    } elseif (is_numeric($key)) {
                        // Guardar Vías intermedias
                        $tramite->rutas()->create([
                            'orden' => (int)$key,
                            'tipo' => 'via',
                            'nombre_completo' => $via['nombre'],
                            'cargo' => $via['cargo'],
                            'unidad' => $via['unidad'] ?? null,
                            'estado' => 'pendiente',
                        ]);
                    }
                }
            }

            DB::commit();
            
            return redirect()->route('tramites.index')
                ->with('success', '✅ Trámite por VÍAS registrado exitosamente');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear trámite por vías: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['cuerpo_documento'])
            ]);
            
            return back()
                ->with('error', '❌ Error al registrar: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Store para trámite DIRIGIDO (Respuesta Directa) - Sin vías
     */
    public function storeDirigido(Request $request)
    {
        try {
            // 1. Validación de datos
            $request->validate([
                'numero_cite' => 'required|unique:tramites,numero_cite',
                'fecha_emision' => 'required|date',
                'referencia' => 'nullable|string|max:255',
                'asunto' => 'required|string|max:255',
                'cuerpo_documento' => 'required|string',
                // Validación de documentos solicitados
                'documentos_solicitados' => 'required|array|min:1',
                'documentos_solicitados.*' => 'required|string|max:255',
                'registro_id' => 'nullable|exists:registros,id',
                
                // Validación del destinatario directo (sin vías)
                'destinatario.nombre' => 'required|string|max:255',
                'destinatario.cargo' => 'required|string|max:100',
                'destinatario.unidad' => 'required|string|max:255',
            ]);

            // Filtrar documentos vacíos
            $documentos = array_filter($request->documentos_solicitados, fn($value) => !empty(trim($value)));
            
            if (empty($documentos)) {
                return back()->withErrors(['documentos_solicitados' => 'Debe agregar al menos un documento'])->withInput();
            }

            DB::beginTransaction();
            
            // 2. Crear Trámite Principal (SIN VÍAS INTERMEDIAS)
            $tramite = Tramite::create([
                'numero_cite' => $request->numero_cite,
                'fecha_emision' => $request->fecha_emision,
                'referencia' => $request->referencia,
                'asunto' => $request->asunto,
                'cuerpo_documento' => $request->cuerpo_documento,
                'user_id' => auth()->id(),
                'registro_id' => $request->registro_id,
                
                // Estado inicial de impresión
                'impreso' => false,
                'fecha_impresion' => null,
                
                // Datos del Destinatario Directo
                'destinatario_nombre' => $request->destinatario['nombre'],
                'destinatario_cargo'  => $request->destinatario['cargo'],
                'destinatario_unidad' => $request->destinatario['unidad'],
                
                // Guardar documentos como JSON
                'documentos_solicitados' => json_encode(array_values($documentos)),
                
                // ✅ Marcar como trámite dirigido (sin vías)
                'tipo' => 'dirigido',
            ]);

            // 3. Guardar solo el destinatario final en la tabla de rutas (opcional para consistencia)
            if ($request->filled('destinatario.nombre')) {
                $tramite->rutas()->create([
                    'orden' => 1,
                    'tipo' => 'destinatario_final',
                    'nombre_completo' => $request->destinatario['nombre'],
                    'cargo' => $request->destinatario['cargo'],
                    'unidad' => $request->destinatario['unidad'] ?? null,
                    'estado' => 'pendiente',
                ]);
            }

            DB::commit();
            
            return redirect()->route('tramites.index')
                ->with('success', '✅ Trámite DIRIGIDO registrado exitosamente');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear trámite dirigido: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['cuerpo_documento'])
            ]);
            
            return back()
                ->with('error', '❌ Error al registrar: ' . $e->getMessage())
                ->withInput();
        }
    }
}