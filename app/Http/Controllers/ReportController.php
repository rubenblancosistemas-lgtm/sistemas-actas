<?php

namespace App\Http\Controllers;

use App\Models\Acta;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar el dashboard de reportes
     */
    public function index()
    {
        $tramitesPorMes = $this->getTramitesPorMes();
        $distribucionEstados = $this->getDistribucionEstados();
        $top5Unidades = $this->getTop5Unidades();

        // Debug: Agregar datos de prueba si no hay datos reales
        if ($tramitesPorMes['total'] == 0) {
            $tramitesPorMes['data'] = [5, 10, 8, 15, 12, 18, 14, 20, 16, 22, 18, 25];
        }

        if ($distribucionEstados['total'] == 0) {
            $distribucionEstados['data'] = [15, 25, 10, 5];
        }

        if ($top5Unidades['total'] == 0) {
            $top5Unidades['data'] = [50, 45, 40, 35, 30];
        }

        return view('reportes.estadisticas', compact(
            'tramitesPorMes',
            'distribucionEstados',
            'top5Unidades'
        ));
    }

    /**
     * Obtener trámites por mes del 2026
     */
    private function getTramitesPorMes()
    {
        $meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];

        $datos = [];
        foreach (range(1, 12) as $mes) {
            $count = Acta::whereYear('created_at', 2026)
                ->where('anio_entrega', 2026)
                ->where('mes_entrega', $meses[$mes - 1])
                ->count();
            $datos[] = $count;
        }

        return [
            'labels' => $meses,
            'data' => $datos,
            'total' => array_sum($datos)
        ];
    }

    /**
     * Obtener distribución de actas por estado
     */
    private function getDistribucionEstados()
    {
        $estados = ['Pendiente', 'Entregada', 'En Revisión', 'Cancelada'];
        $colores = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0'];
        
        $datos = [];
        foreach ($estados as $estado) {
            $datos[] = Acta::where('estado', $estado)->count();
        }

        return [
            'labels' => $estados,
            'data' => $datos,
            'colors' => $colores,
            'total' => array_sum($datos)
        ];
    }

    /**
     * Obtener Top 5 unidades con más trámites
     */
    private function getTop5Unidades()
    {
        $unidades = Acta::leftJoin('registros', 'actas.registro_id', '=', 'registros.id')
            ->selectRaw('COALESCE(registros.numero_contrato, "General") as unidad')
            ->selectRaw('COUNT(actas.id) as total')
            ->groupBy('registros.numero_contrato')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $labels = $unidades->pluck('unidad')->toArray();
        $datos = $unidades->pluck('total')->toArray();

        // Si no hay datos, retornar datos de ejemplo
        if (empty($labels)) {
            $labels = ['Unidad 1', 'Unidad 2', 'Unidad 3', 'Unidad 4', 'Unidad 5'];
            $datos = [0, 0, 0, 0, 0];
        }

        return [
            'labels' => $labels,
            'data' => $datos,
            'total' => array_sum($datos)
        ];
    }

    /**
     * API: Obtener datos JSON para AJAX
     */
    public function dataApi()
    {
        return response()->json([
            'tramitesPorMes' => $this->getTramitesPorMes(),
            'distribucionEstados' => $this->getDistribucionEstados(),
            'top5Unidades' => $this->getTop5Unidades()
        ]);
    }
}
