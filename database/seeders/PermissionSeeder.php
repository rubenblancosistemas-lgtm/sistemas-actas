<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar permisos y roles existentes (opcional)
        // Permission::truncate();
        // Role::truncate();

        // Crear permisos por módulo
        $permissions = [
            // Dashboard
            'view-dashboard',
            
            // Contratos
            'view-contracts',
            'create-contracts',
            'edit-contracts',
            'delete-contracts',
            
            // Actas
            'view-actas',
            'create-actas',
            'edit-actas',
            'delete-actas',
            'print-actas',
            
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
            
            // Reportes
            'view-reports',
            'print-reports',
        ];

        // Crear cada permiso
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Crear roles y asignar permisos
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $archivistaRole = Role::firstOrCreate(['name' => 'archivista', 'guard_name' => 'web']);
        $operadorRole = Role::firstOrCreate(['name' => 'operador', 'guard_name' => 'web']);
        $visualizadorRole = Role::firstOrCreate(['name' => 'visualizador', 'guard_name' => 'web']);

        // Asignar TODOS los permisos al admin
        $adminRole->syncPermissions(Permission::all());

        // Asignar permisos específicos a cada rol
        $archivistaRole->syncPermissions([
            'view-contracts', 'create-contracts', 'edit-contracts',
            'view-actas', 'create-actas', 'edit-actas', 'print-actas',
            'view-reports', 'print-reports',
        ]);

        $operadorRole->syncPermissions([
            'view-contracts', 'create-contracts',
            'view-actas', 'create-actas',
            'view-reports',
        ]);

        $visualizadorRole->syncPermissions([
            'view-dashboard',
            'view-contracts',
            'view-actas',
            'view-reports',
        ]);

        $this->command->info('✅ Permisos y roles creados exitosamente');
    }
}