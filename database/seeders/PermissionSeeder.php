<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Resetear caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Definir todos los permisos por módulo
        $permissions = [
            // Registros/Contratos
            'view-registros',
            'create-registros',
            'edit-registros',
            'delete-registros',
            'print-registros',
            'export-registros',
            
            // Actas
            'view-actas',
            'create-actas',
            'edit-actas',
            'delete-actas',
            'print-actas',
            'export-actas',
            
            // Usuarios
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            
            // Roles y Permisos
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',
            'assign-permissions',
            
            // Permisos
            'view-permissions',
            'create-permissions',
            'edit-permissions',
            'delete-permissions',
            
            // Actividades/Logs
            'view-activities',
            'export-activities',
            
            // Trámites
            'view-tramites',
            'create-tramites',
            'edit-tramites',
            'delete-tramites',
            'print-tramites',
            'export-tramites',
            'receive-tramites',
            'email-tramites',
            
            // Empresas
            'view-empresas',
            'create-empresas',
            'edit-empresas',
            'delete-empresas',
            
            // Documentación/Centro de Ayuda
            'view-documentacion',
            'create-documentacion',
            'edit-documentacion',
            'delete-documentacion',
            
            // Historial de Impresiones
            'view-historial',
            'export-historial',
            
            // Configuración
            'view-settings',
            'edit-settings',
            
            // Configuración General del Sistema
            'view-configuracion',
            'edit-configuracion',
            
            // Perfil
            'view-profile',
            'edit-profile',
            
            // Búsquedas y Reportes
            'search-registros',
            'search-tramites',
            'view-reportes',
            'export-reportes',
        ];

        // Crear permisos
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Asignar permisos a roles
        $adminRole = Role::where('name', 'admin')->first();
        $archivistaRole = Role::where('name', 'archivista')->first();
        $operadorRole = Role::where('name', 'operador')->first();
        $visualizadorRole = Role::where('name', 'visualizador')->first();

        if ($adminRole) {
            // Admin tiene todos los permisos
            $adminRole->syncPermissions(Permission::all());
        }

        if ($archivistaRole) {
            // Archivista: gestión completa de registros y actas
            $archivistaPermissions = [
                'view-registros', 'create-registros', 'edit-registros', 'delete-registros',
                'print-registros', 'export-registros',
                'view-actas', 'create-actas', 'edit-actas', 'delete-actas',
                'print-actas', 'export-actas',
                'view-tramites', 'create-tramites', 'edit-tramites',
                'print-tramites', 'export-tramites',
                'view-empresas', 'create-empresas', 'edit-empresas',
                'view-historial', 'export-historial',
                'view-documentacion',
                'search-registros', 'search-tramites',
                'view-profile', 'edit-profile',
            ];
            $archivistaRole->syncPermissions($archivistaPermissions);
        }

        if ($operadorRole) {
            // Operador: permisos básicos de operación
            $operadorPermissions = [
                'view-registros', 'create-registros', 'edit-registros',
                'view-actas', 'create-actas',
                'view-tramites', 'create-tramites',
                'view-empresas',
                'view-historial',
                'view-documentacion',
                'search-registros', 'search-tramites',
                'view-profile', 'edit-profile',
            ];
            $operadorRole->syncPermissions($operadorPermissions);
        }

        if ($visualizadorRole) {
            // Visualizador: solo lectura
            $visualizadorPermissions = [
                'view-registros',
                'view-actas',
                'view-tramites',
                'view-empresas',
                'view-documentacion',
                'search-registros', 'search-tramites',
                'view-profile',
            ];
            $visualizadorRole->syncPermissions($visualizadorPermissions);
        }

        $this->command->info('✅ Permisos y roles creados exitosamente!');
    }
}