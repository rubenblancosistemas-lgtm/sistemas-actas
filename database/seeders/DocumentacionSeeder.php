<?php

namespace Database\Seeders;

use App\Models\Documentacion;
use Illuminate\Database\Seeder;

class DocumentacionSeeder extends Seeder
{
    public function run(): void
    {
        $documentos = [
            [
                'titulo' => 'Manual de Administración del Sistema',
                'descripcion' => 'Guía completa para administradores sobre gestión de usuarios, roles y permisos',
                'tipo' => 'manual',
                'rol_requerido' => 'admin',
                'categoria' => 'usuarios',
                'orden' => 1,
            ],
            [
                'titulo' => 'Gestión de Contratos - Tutorial',
                'descripcion' => 'Cómo crear, editar y gestionar contratos en el sistema',
                'tipo' => 'video',
                'rol_requerido' => 'all',
                'categoria' => 'contratos',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'orden' => 2,
            ],
            [
                'titulo' => 'Cómo crear Trámites por Vías',
                'descripcion' => 'Tutorial paso a paso para crear trámites con múltiples destinatarios',
                'tipo' => 'tutorial',
                'rol_requerido' => 'all',
                'categoria' => 'tramites',
                'orden' => 3,
            ],
            [
                'titulo' => 'Generación de Reportes',
                'descripcion' => 'Aprende a generar y exportar reportes del sistema',
                'tipo' => 'video',
                'rol_requerido' => 'all',
                'categoria' => 'reportes',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'orden' => 4,
            ],
            [
                'titulo' => 'Preguntas Frecuentes - General',
                'descripcion' => 'Respuestas a las preguntas más comunes sobre el sistema',
                'tipo' => 'faq',
                'rol_requerido' => 'all',
                'categoria' => 'general',
                'orden' => 5,
            ],
        ];

        foreach ($documentos as $doc) {
            Documentacion::create($doc);
        }
    }
}