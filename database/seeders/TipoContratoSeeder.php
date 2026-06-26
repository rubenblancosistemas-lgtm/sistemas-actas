<?php
// database/seeders/TipoContratoSeeder.php

namespace Database\Seeders;

use App\Models\TipoContrato;
use Illuminate\Database\Seeder;

class TipoContratoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'Obras'],
            ['nombre' => 'SS. Grales'],
            ['nombre' => 'Bienes'],
            ['nombre' => 'Modificatorios'],
        ];

        foreach ($tipos as $tipo) {
            TipoContrato::firstOrCreate($tipo);
        }

        $this->command->info('✅ Tipos de contrato registrados exitosamente');
    }
}