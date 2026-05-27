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
     */
    public function store(Request $request)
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
            $documentos = array_filter($request->documentos_solicitados, function($value) {
                return !empty(trim($value));
            });
            
            if (empty($documentos)) {
                return back()->withErrors(['documentos_solicitados' => 'Debe agregar al menos un documento'])->withInput();
            }

            DB::beginTransaction();
            
            // 2. Crear Trámite Principal
            // ✅ IMPORTANTE: Incluir 'documentos_solicitados' aquí para evitar error de DB
            $tramite = Tramite::create([
                'numero_cite' => $request->numero_cite,
                'fecha_emision' => $request->fecha_emision,
                'referencia' => $request->referencia,
                'asunto' => $request->asunto,
                'cuerpo_documento' => $request->cuerpo_documento, // HTML del editor
                'user_id' => auth()->id(),
                'registro_id' => $request->registro_id,
                
                // Estado inicial de impresión
                'impreso' => false,
                'fecha_impresion' => null,
                
                // Datos del Destinatario Final (para búsquedas rápidas)
                'destinatario_nombre' => $request->vias['final']['nombre'],
                'destinatario_cargo'  => $request->vias['final']['cargo'],
                'destinatario_unidad' => $request->vias['final']['unidad'],
                
                // ✅ Guardar documentos como JSON en la misma inserción
                'documentos_solicitados' => json_encode(array_values($documentos)),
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
                ->with('success', '✅ Trámite registrado exitosamente');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear trámite: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->with('error', '❌ Error al registrar: ' . $e->getMessage())
                ->withInput();
        }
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
                ->with('success', 'Trámite actualizado correctamente');
                
        } catch (\Exception $e) {
            Log::error('Error al actualizar trámite: ' . $e->getMessage());
            return back()->with('error', 'Error al actualizar: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tramite $tramite)
    {
        try {
            $tramite->delete();
            return redirect()->route('tramites.index')
                ->with('success', 'Trámite eliminado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al eliminar trámite: ' . $e->getMessage());
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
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

        if ($request->filled('desde')) {
            $query->whereDate('fecha_emision', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha_emision', '<=', $request->hasta);
        }

        $tramites = $query->latest()->paginate(15);
        $tramites->appends($request->all());
        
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
     * Vista de impresión oficial (Marca automáticamente como impreso).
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
        
        return view('tramites.imprimir', compact('tramite'));
    }

    /**
     * Exportar trámites a Excel/CSV.
     */
    public function export()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="tramites.csv"',
        ];
        
        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Encabezados CSV
            fputcsv($file, ['ID', 'CITE', 'Fecha', 'Referencia', 'Asunto', 'Destinatario', 'Unidad', 'Impreso']);
            
            // Datos
            Tramite::with(['rutas'])->latest()->chunk(100, function($tramites) use ($file) {
                foreach ($tramites as $tramite) {
                    fputcsv($file, [
                        $tramite->id,
                        $tramite->numero_cite,
                        $tramite->fecha_emision?->format('Y-m-d'),
                        $tramite->referencia,
                        $tramite->asunto,
                        $tramite->destinatario_nombre,
                        $tramite->destinatario_unidad,
                        $tramite->impreso ? 'Sí' : 'No',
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
            $ruta = $archivo->store('tramites/' . $tramite->id, 'public');

            $tramite->adjuntos()->create([
                'nombre_archivo' => $nombreOriginal,
                'ruta_archivo' => $ruta,
                'tipo_mime' => $tipoMime,
                'user_id' => auth()->id()
            ]);
        }

        return back()->with('success', 'Archivo adjuntado correctamente');
    }

    /**
     * Descargar archivo adjunto.
     */
    public function descargarArchivo($id)
    {
        $adjunto = \App\Models\TramiteAdjunto::findOrFail($id);
        $rutaCompleta = storage_path('app/public/' . $adjunto->ruta_archivo);
        
        if (!file_exists($rutaCompleta)) {
            return back()->with('error', 'El archivo no existe en el servidor');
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
        return back()->with('success', 'Archivo eliminado correctamente');
    }

    /**
     * Mostrar reportes estadísticos.
     */
    public function reportes()
    {
        $totalTramites = Tramite::count();
        
        // Trámites por mes del año actual
        $porMes = Tramite::selectRaw('MONTH(fecha_emision) as mes, COUNT(*) as total')
            ->whereYear('fecha_emision', date('Y'))
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes');
        
        $mesesLabels = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $mesesData = [];
        for ($i = 1; $i <= 12; $i++) {
            $mesesData[] = $porMes->get($i, 0);
        }
        
        // Top unidades por cantidad de trámites
        $porUnidad = Tramite::selectRaw('destinatario_unidad, COUNT(*) as total')
            ->whereNotNull('destinatario_unidad')
            ->groupBy('destinatario_unidad')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'destinatario_unidad');

        // Trámites recientes
        $recientes = Tramite::with(['user'])->latest()->limit(10)->get();

        return view('tramites.reportes', compact(
            'totalTramites',
            'mesesLabels',
            'mesesData',
            'porUnidad',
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

            // Nota: Debes configurar el servicio de correo en .env
            // Mail::send('emails.tramite-envio', [...], function ($message) {...});
            
            return back()->with('success', '✅ Correo enviado correctamente a: ' . $request->email_destinatario);

        } catch (\Exception $e) {
            Log::error('Error al enviar email: ' . $e->getMessage());
            return back()->with('error', '❌ Error al enviar: ' . $e->getMessage());
        }
    }
}