<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cargo;

class CargoSeeder extends Seeder
{
    public function run(): void
    {
        $cargos = [
            ['id' => 1, 'nombre' => 'ALCALDE/ALCALDESA', 'descripcion' => null, 'activo' => 1],
            ['id' => 2, 'nombre' => 'SECRETARIO(A)', 'descripcion' => null, 'activo' => 1],
            ['id' => 5, 'nombre' => 'ASESOR', 'descripcion' => null, 'activo' => 1],
            ['id' => 6, 'nombre' => 'DIRECTOR A', 'descripcion' => null, 'activo' => 1],
            ['id' => 7, 'nombre' => 'DIRECTOR B', 'descripcion' => null, 'activo' => 1],
            ['id' => 8, 'nombre' => 'DIRECTOR C', 'descripcion' => null, 'activo' => 1],
            ['id' => 9, 'nombre' => 'JEFE A', 'descripcion' => null, 'activo' => 1],
            ['id' => 11, 'nombre' => 'JEFE C / RESPONSABLE DE ÁREA I', 'descripcion' => null, 'activo' => 1],
            ['id' => 12, 'nombre' => 'RESPONSABLE DE ÁREA II', 'descripcion' => null, 'activo' => 1],
            ['id' => 13, 'nombre' => 'PROFESIONAL A', 'descripcion' => null, 'activo' => 1],
            ['id' => 14, 'nombre' => 'PROFESIONAL B', 'descripcion' => null, 'activo' => 1],
            ['id' => 15, 'nombre' => 'PROFESIONAL C / RESPONSABLE DE ÁREA III', 'descripcion' => null, 'activo' => 1],
            ['id' => 16, 'nombre' => 'PROFESIONAL D / RESPONSABLE DE ÁREA IV', 'descripcion' => null, 'activo' => 1],
            ['id' => 17, 'nombre' => 'PROFESIONAL E', 'descripcion' => null, 'activo' => 1],
            ['id' => 18, 'nombre' => 'PROFESIONAL F', 'descripcion' => null, 'activo' => 1],
            ['id' => 19, 'nombre' => 'TÉCNICO ADMINISTRATIVO A', 'descripcion' => null, 'activo' => 1],
            ['id' => 20, 'nombre' => 'TÉCNICO ADMINISTRATIVO B', 'descripcion' => null, 'activo' => 1],
            ['id' => 21, 'nombre' => 'TÉCNICO ADMINISTRATIVO C', 'descripcion' => null, 'activo' => 1],
            ['id' => 22, 'nombre' => 'LABORAL', 'descripcion' => null, 'activo' => 1],
            ['id' => 25, 'nombre' => 'SUB ALCALDE(SA)', 'descripcion' => null, 'activo' => 1],
            ['id' => 26, 'nombre' => 'JEFE B', 'descripcion' => null, 'activo' => 1],
        ];

        foreach ($cargos as $cargo) {
            Cargo::updateOrCreate(
                ['id' => $cargo['id']],
                [
                    'nombre' => $cargo['nombre'],
                    'descripcion' => $cargo['descripcion'],
                    'activo' => $cargo['activo'],
                ]
            );
        }

        $this->command->info('✅ Se registraron ' . count($cargos) . ' cargos exitosamente');
    }
}
