<?php

namespace App\Exports;

use App\Models\Tramite;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TramitesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        // Exportamos todos los trámites con sus relaciones
        return Tramite::with(['registro', 'user'])->get();
    }

    // Encabezados de las columnas en Excel
    public function headings(): array
    {
        return [
            'CITE',
            'Fecha Emisión',
            'Destinatario',
            'Cargo',
            'Unidad',
            'Asunto',
            'Estado',
            'Contrato Vinculado',
            'Registrado por',
        ];
    }

    // Mapeo de datos (qué dato va en qué columna)
    public function map($tramite): array
    {
        return [
            $tramite->numero_cite,
            $tramite->fecha_emision->format('d/m/Y'),
            $tramite->destinatario_nombre,
            $tramite->destinatario_cargo,
            $tramite->destinatario_unidad,
            $tramite->asunto,
            ucfirst(str_replace('_', ' ', $tramite->estado)), // Pone la primera letra en mayúscula
            $tramite->registro ? $tramite->registro->numero_contrato : 'Sin contrato',
            $tramite->user ? $tramite->user->name : 'Sistema',
        ];
    }

    // Estilos opcionales para el Excel (Negritas en encabezado)
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
