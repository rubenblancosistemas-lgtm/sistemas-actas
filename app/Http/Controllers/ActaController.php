<?php

namespace App\Http\Controllers;

use App\Models\Acta;
use App\Models\ActaDocumento;
use App\Models\HistorialImpresion;
use App\Models\Registro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ActaController extends Controller
{
    /**
     * Mostrar formulario de creación
     */
    public function create(Registro $registro)
    {
        return view('actas.create', compact('registro'));
    }

    /**
     * Guardar nueva acta
     */
    public function store(Request $request, Registro $registro = null)
    {
        if (!$registro && $request->filled('registro_id')) {
            $registro = Registro::findOrFail($request->input('registro_id'));
        }

        if (!$registro) {
            abort(404, 'Registro no encontrado. No se puede guardar el acta.');
        }

        // VALIDACIÓN FLEXIBLE - Acepta AMBOS tipos de formulario
        $rules = [
            'numero_acta' => 'nullable|string|max:255',
            'codigo_acta' => 'nullable|string|max:255',
            'codigo_interno' => 'nullable|string|max:255',
            'hoja_ruta' => 'required|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            
            // Acepta fecha completa (date picker) O campos separados
            'fecha_entrega' => 'nullable|date',
            'dia_entrega' => 'nullable|integer|min:1|max:31',
            'mes_entrega' => 'nullable|string',
            'anio_entrega' => 'nullable|integer|min:2020|max:2030',
            
            'hora_entrega' => 'required|string',
            
            // Acepta ambos nombres de campo
            'nombre_destinatario' => 'nullable|string|max:255',
            'nombre_receptor' => 'nullable|string|max:255',
            'ci_destinatario' => 'nullable|string|max:50',
            'ci_receptor' => 'nullable|string|max:50',
            
            'tipo_documento' => 'nullable|string|max:255',
            'numero_documento' => 'nullable|string|max:255',
            'ejemplares' => 'nullable|integer|min:1',
            'documentos' => 'nullable|array',
            'documentos.*.tipo_documento' => 'nullable|string|max:255',
            'documentos.*.nombre_documento' => 'nullable|string|max:255',
            'documentos.*.numero_documento' => 'nullable|string|max:255',
            'documentos.*.codigo_adicional' => 'nullable|string|max:255',
            'documentos.*.cantidad_ejemplares' => 'nullable|integer|min:1',
            'documentos.*.tipo_copia' => 'nullable|string|max:255',
        ];

        // Validación personalizada
        $validator = Validator::make($request->all(), $rules);
        
        $validator->after(function ($validator) use ($request) {
            if (!$request->filled('nombre_destinatario') && !$request->filled('nombre_receptor')) {
                $validator->errors()->add('nombre_destinatario', 'El nombre del receptor/destinatario es obligatorio.');
            }
            
            if (!$request->filled('ci_destinatario') && !$request->filled('ci_receptor')) {
                $validator->errors()->add('ci_destinatario', 'El número de CI es obligatorio.');
            }
            
            if (!$request->filled('fecha_entrega') && !$request->filled('dia_entrega')) {
                $validator->errors()->add('fecha_entrega', 'La fecha de entrega es obligatoria.');
            }
            
            if (!$request->filled('hora_entrega')) {
                $validator->errors()->add('hora_entrega', 'La hora de entrega es obligatoria.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        // 1. Generar código_interno automáticamente si no se proporciona
        $codigoInterno = $validated['codigo_interno'] ?? $validated['codigo_acta'] ?? null;
        
        if (!$codigoInterno) {
            $prefijo = 'UAC/AL';
            $numeroActa = str_pad($registro->actas()->count() + 1, 3, '0', STR_PAD_LEFT);
            $codigoContrato = $registro->codigo_identificacion ?? 'GAMEA-00000';
            $numeroContrato = preg_match('/GAMEA-(\d+)/', $codigoContrato, $matches) ? $matches[1] : '00000';
            $anioActual = date('Y');
            
            $codigoInterno = "{$prefijo}/Nº {$numeroActa}/{$codigoContrato}-{$anioActual}";
        }

        // 2. Procesar Fecha
        $mesesMap = [
            1 => 'ENERO', 2 => 'FEBRERO', 3 => 'MARZO', 4 => 'ABRIL', 5 => 'MAYO',
            6 => 'JUNIO', 7 => 'JULIO', 8 => 'AGOSTO', 9 => 'SEPTIEMBRE',
            10 => 'OCTUBRE', 11 => 'NOVIEMBRE', 12 => 'DICIEMBRE',
        ];

        if (!empty($validated['fecha_entrega'])) {
            $fechaObj = Carbon::parse($validated['fecha_entrega']);
            $dia = $fechaObj->day;
            $mes = $mesesMap[$fechaObj->month] ?? 'ENERO';
            $anio = $fechaObj->year;
        } else {
            $dia = $validated['dia_entrega'] ?? date('d');
            $mes = $validated['mes_entrega'] ?? 'ENERO';
            $anio = $validated['anio_entrega'] ?? date('Y');
        }

        // 3. Unificar nombre y CI
        $nombreDestinatario = $validated['nombre_destinatario'] 
                            ?? $validated['nombre_receptor'] 
                            ?? 'NO ESPECIFICADO';
        
        $ciDestinatario = $validated['ci_destinatario'] 
                        ?? $validated['ci_receptor'] 
                        ?? 'N/A';
        
        $ciudad = $validated['ciudad'] ?? 'El Alto';

        // 4. Número de Acta
        $numeroActa = $validated['numero_acta'] ?? str_pad($registro->actas()->count() + 1, 3, '0', STR_PAD_LEFT);

        // 5. Guardar Acta en Base de Datos
        $acta = Acta::create([
            'numero_acta' => $numeroActa,
            'codigo_interno' => $codigoInterno,
            'hoja_ruta' => $validated['hoja_ruta'],
            'ciudad' => $ciudad,
            'hora_entrega' => $validated['hora_entrega'],
            'dia_entrega' => $dia,
            'mes_entrega' => $mes,
            'anio_entrega' => $anio,
            'nombre_destinatario' => strtoupper($nombreDestinatario),
            'ci_destinatario' => $ciDestinatario,
            'registro_id' => $registro->id,
        ]);

        // 6. Procesar Documentos
        $documentosData = $validated['documentos'] ?? [];
        
        if (empty($documentosData) && isset($validated['tipo_documento'])) {
            $documentosData = [[
                'tipo_documento' => $validated['tipo_documento'],
                'nombre_documento' => 'Documento',
                'numero_documento' => $validated['numero_documento'] ?? 'N/A',
                'codigo_adicional' => null,
                'cantidad_ejemplares' => $validated['ejemplares'] ?? 1,
                'tipo_copia' => 'Fotostática legalizada',
            ]];
        }

        foreach ($documentosData as $index => $docData) {
            ActaDocumento::create([
                'acta_id' => $acta->id,
                'tipo_documento' => $docData['tipo_documento'],
                'nombre_documento' => strtoupper($docData['nombre_documento'] ?? 'Documento ' . ($index + 1)),
                'numero_documento' => $docData['numero_documento'],
                'codigo_adicional' => $docData['codigo_adicional'] ?? null,
                'cantidad_ejemplares' => $docData['cantidad_ejemplares'],
                'tipo_copia' => $docData['tipo_copia'] ?? 'Fotostática legalizada',
                'orden' => $index + 1,
            ]);
        }

        $acta->load(['documentos', 'registro']);

        // 7. Generar PDF
        $pdf = Pdf::loadView('actas.pdf', compact('acta'));
        $filename = 'Acta_' . preg_replace('/[^A-Za-z0-9\-_.]/', '_', $acta->codigo_interno) . '.pdf';
        Storage::disk('local')->put('actas/' . $filename, $pdf->output());

        // 8. Registrar en Historial de Impresiones
        $actaHistory = [
            'registro_id' => $registro->id,
            'user_id' => auth()->id(),
            'fecha_impresion' => now(),
        ];

        if (Schema::hasColumn('historial_impresiones', 'categoria')) {
            $actaHistory['categoria'] = 'Acta de Entrega';
        }
        if (Schema::hasColumn('historial_impresiones', 'codigo_acta')) {
            $actaHistory['codigo_acta'] = $acta->codigo_interno;
        }
        if (Schema::hasColumn('historial_impresiones', 'hoja_ruta')) {
            $actaHistory['hoja_ruta'] = $acta->hoja_ruta;
        }
        if (Schema::hasColumn('historial_impresiones', 'tipo_documento')) {
            $actaHistory['tipo_documento'] = $acta->documentos->first()->tipo_documento ?? null;
        }
        if (Schema::hasColumn('historial_impresiones', 'ejemplares')) {
            $actaHistory['ejemplares'] = $acta->documentos->sum('cantidad_ejemplares');
        }
        if (Schema::hasColumn('historial_impresiones', 'pdf_path')) {
            $actaHistory['pdf_path'] = 'actas/' . $filename;
        }
        if (Schema::hasColumn('historial_impresiones', 'descripcion')) {
            $actaHistory['descripcion'] = 'Acta guardada y generada como PDF.';
        }

        HistorialImpresion::create($actaHistory);

        return redirect()->route('registros.show', $registro)
            ->with('success', '✅ Acta de Entrega guardada correctamente. Código: ' . $codigoInterno);
    }

    /**
     * Imprimir acta
     */
    public function imprimir(Acta $acta)
    {
        $acta->load(['documentos', 'registro']);

        $nombreArchivo = 'Acta_' . preg_replace('/[^A-Za-z0-9\-_.]/', '_', $acta->codigo_interno) . '.pdf';

        $reimpresionHistory = [
            'registro_id' => $acta->registro_id,
            'user_id' => auth()->id(),
            'fecha_impresion' => now(),
            'pdf_path' => 'actas/' . $nombreArchivo,
            'descripcion' => 'Reimpresión del acta de entrega.',
        ];

        if (Schema::hasColumn('historial_impresiones', 'categoria')) {
            $reimpresionHistory['categoria'] = 'Reimpresión de Acta';
        }
        if (Schema::hasColumn('historial_impresiones', 'codigo_acta')) {
            $reimpresionHistory['codigo_acta'] = $acta->codigo_interno;
        }
        if (Schema::hasColumn('historial_impresiones', 'hoja_ruta')) {
            $reimpresionHistory['hoja_ruta'] = $acta->hoja_ruta;
        }
        if (Schema::hasColumn('historial_impresiones', 'tipo_documento')) {
            $reimpresionHistory['tipo_documento'] = $acta->documentos->first()->tipo_documento ?? null;
        }
        if (Schema::hasColumn('historial_impresiones', 'ejemplares')) {
            $reimpresionHistory['ejemplares'] = $acta->documentos->sum('cantidad_ejemplares');
        }

        HistorialImpresion::create($reimpresionHistory);
        
        $pdf = Pdf::loadView('actas.pdf', compact('acta'));
        return $pdf->stream($nombreArchivo);
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Acta $acta)
    {
        $acta->load(['documentos', 'registro']);
        return view('actas.edit', compact('acta'));
    }

    /**
     * Actualizar acta
     */
    public function update(Request $request, Acta $acta)
    {
        // Aquí puedes agregar la lógica de actualización si la necesitas
        // Por ahora redirige con mensaje
        return redirect()->back()->with('info', 'Funcionalidad de edición en desarrollo.');
    }

    /**
     * Eliminar un acta
     */
    public function destroy(Acta $acta)
    {
        try {
            DB::beginTransaction();
            
            // Eliminar documentos asociados
            if ($acta->documentos()->exists()) {
                $acta->documentos()->delete();
            }
            
            // Eliminar acta
            $codigoActa = $acta->codigo_acta;
            $acta->delete();
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', "✅ Acta <strong>{$codigoActa}</strong> eliminada correctamente.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', '❌ Error al eliminar el acta: ' . $e->getMessage());
        }
    }
}