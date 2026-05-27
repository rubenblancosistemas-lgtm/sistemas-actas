<?php

namespace App\Http\Controllers;

use App\Models\HistorialImpresion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class HistorialImpresionController extends Controller
{
    public function index()
    {
        $hasCategoria = Schema::hasColumn('historial_impresiones', 'categoria');
        $hasEjemplares = Schema::hasColumn('historial_impresiones', 'ejemplares');

        if ($hasCategoria) {
            $categorias = HistorialImpresion::selectRaw('categoria, COUNT(*) as total')
                ->groupBy('categoria')
                ->orderByDesc('total')
                ->get();

            $totales = HistorialImpresion::selectRaw('categoria, COUNT(*) as total, SUM(ejemplares) as ejemplares')
                ->groupBy('categoria')
                ->orderByDesc('total')
                ->get();
        } else {
            $categorias = collect([
                (object)[
                    'categoria' => 'General',
                    'total' => HistorialImpresion::count(),
                ],
            ]);

            $totales = collect([
                (object)[
                    'categoria' => 'General',
                    'total' => HistorialImpresion::count(),
                    'ejemplares' => $hasEjemplares ? HistorialImpresion::sum('ejemplares') : 0,
                ],
            ]);
        }

        $historias = HistorialImpresion::with(['user', 'registro'])
            ->latest()
            ->paginate(20);

        return view('historial_impresiones.index', compact('categorias', 'totales', 'historias'));
    }
}
