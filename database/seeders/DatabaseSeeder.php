<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;           // ✅ Modelo CORRECTO de Spatie
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Empresa;
use App\Models\TipoContrato;
use App\Models\Registro;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 🔥 IMPORTANTE: Resetear caché de permisos PRIMERO
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1️⃣ Crear Roles CON guard_name (OBLIGATORIO en Spatie v5+)
        $roleAdmin = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $roleArchivista = Role::create(['name' => 'archivista', 'guard_name' => 'web']);
        $roleOperador = Role::create(['name' => 'operador', 'guard_name' => 'web']);
        $roleVisualizador = Role::create(['name' => 'visualizador', 'guard_name' => 'web']);

        // 2️⃣ Crear Usuario Administrador
        $admin = User::create([
            'name' => 'ADMINISTRADOR SISTEMA',
            'email' => 'admin@elalto.gob.bo',
            'password' => Hash::make('Admin123456'),
            'cargo' => 'JEFE DE UNIDAD',
            'unidad' => 'ARCHIVO CENTRAL',
            'estado' => 'activo'
        ]);
        
        // ✅ CORRECTO: Usar assignRole() de Spatie (NO attach())
        $admin->assignRole('admin');

        // 3️⃣ Crear Tipos de Contrato
        $tipoObras = TipoContrato::create(['nombre' => 'OBRAS']);
        $tipoSsGrales = TipoContrato::create(['nombre' => 'SS. GRALES']);
        $tipoBienes = TipoContrato::create(['nombre' => 'BIENES']);
        $tipoModificatorios = TipoContrato::create(['nombre' => 'MODIFICATORIOS']);

        // 4️⃣ Crear Empresas
        $empresa1 = Empresa::create(['nombre' => 'CONSTRUCCIONES CONSULTORES ECH ROM S.R.L.']);
        $empresa2 = Empresa::create(['nombre' => 'SANDRA TERÁN PEÑARANDA, REPRESENTANTE LEGAL - LA BOLIVIANA CIACRUZ']);
        $empresa3 = Empresa::create(['nombre' => 'NATHALY NADIR CHUMACERO - ASOCIACIÓN ACCIDENTAL ADRIAN CASTILLO']);
        $empresa4 = Empresa::create(['nombre' => 'COMPAÑÍA COMERCIAL GENERAL INDUSTRIAL LIMITADA CGI-LTDA.']);
        $empresa5 = Empresa::create(['nombre' => 'EE.SS. ILLIMANI S.R.L.']);
        $empresa6 = Empresa::create(['nombre' => 'JAIME CHAVEZ SOLANO, REPRESENTANTE LEGAL DE LA COMPAÑÍA DE LIMPIEZA E INGENIERIA AMBIENTAL S.R.L.']);

        // 5️⃣ Crear Registros de Contratos (Datos del Excel)
        // OBRAS
        Registro::create([
            'numero_contrato' => '001/26',
            'codigo_identificacion' => 'ANPE/SADM-1/O/031/25',
            'objeto_proyecto' => 'MEJ. PLAZA CHACARILLA CIUDAD SATELITE PLAN 405 D-1',
            'monto' => 224279.11,
            'empresa_id' => $empresa1->id,
            'tipo_contrato_id' => $tipoObras->id
        ]);

        Registro::create([
            'numero_contrato' => '002/26',
            'codigo_identificacion' => 'ANPE/SADM-1/O/037/25',
            'objeto_proyecto' => 'CONST. ALCANTARILLADO PLUVIAL AV. TIHUANACU CENTRAL 12 DE OCTUBRE D-1',
            'monto' => 223068.00,
            'empresa_id' => $empresa1->id,
            'tipo_contrato_id' => $tipoObras->id
        ]);

        // SS. GRALES
        Registro::create([
            'numero_contrato' => '001/26',
            'codigo_identificacion' => 'LP/CPN-S/001/25',
            'objeto_proyecto' => 'CONTRATACIÓN DE SEGUROS',
            'monto' => 3137632.86,
            'empresa_id' => $empresa2->id,
            'tipo_contrato_id' => $tipoSsGrales->id
        ]);

        Registro::create([
            'numero_contrato' => '003/26',
            'codigo_identificacion' => 'ANPE/ST/UACM/001/25',
            'objeto_proyecto' => 'SUPERVISIÓN TÉCNICA CONST. PAVIMENTO RÍGIDO AV. ADRIÁN CASTILLO',
            'monto' => 730000.00,
            'empresa_id' => $empresa3->id,
            'tipo_contrato_id' => $tipoSsGrales->id
        ]);

        Registro::create([
            'numero_contrato' => '004/26',
            'codigo_identificacion' => 'ANPE/UACM/237/25',
            'objeto_proyecto' => 'SERVICIO DE MANTENIMIENTO DE 5 ASCENSORES 2026',
            'monto' => 66000.00,
            'empresa_id' => $empresa4->id,
            'tipo_contrato_id' => $tipoSsGrales->id
        ]);

        // BIENES
        Registro::create([
            'numero_contrato' => '001/26',
            'codigo_identificacion' => 'CD/UACM/001/26',
            'objeto_proyecto' => 'ADQUISICION DE GASOLINA',
            'monto' => 243600.00,
            'empresa_id' => $empresa5->id,
            'tipo_contrato_id' => $tipoBienes->id
        ]);

        Registro::create([
            'numero_contrato' => '002/26',
            'codigo_identificacion' => 'CD/UACM/002/26',
            'objeto_proyecto' => 'ADQUISICION DE DIESEL',
            'monto' => 196000.00,
            'empresa_id' => $empresa5->id,
            'tipo_contrato_id' => $tipoBienes->id
        ]);

        Registro::create([
            'numero_contrato' => '003/26',
            'codigo_identificacion' => 'CD/UACM/003/26',
            'objeto_proyecto' => 'ADQUISICION DE DIESEL Y GASOLINA',
            'monto' => 125840.00,
            'empresa_id' => $empresa5->id,
            'tipo_contrato_id' => $tipoBienes->id
        ]);

        // MODIFICATORIOS
        Registro::create([
            'numero_contrato' => 'MODIFICATORIO Nº 2',
            'codigo_identificacion' => 'LP-C/00116',
            'al_contrato' => 'CONTRATO Nº 016/18',
            'objeto_proyecto' => 'TRATAMIENTO Y DISPOSICIÓN FINAL DE RESIDUOS SÓLIDOS',
            'monto' => 224279.11,
            'empresa_id' => $empresa6->id,
            'tipo_contrato_id' => $tipoModificatorios->id
        ]);

        $this->command->info('✅ ¡Base de datos sembrada exitosamente!');
        $this->command->info('🔑 Credenciales: admin@elalto.gob.bo / Admin123456');
    }
}