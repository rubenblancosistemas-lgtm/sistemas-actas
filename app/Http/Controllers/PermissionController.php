<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    /**
     * Listar permisos agrupados por módulo + roles + mapa de permisos por rol
     */
    public function index()
    {
        $permissions = Permission::all()
            ->groupBy(function ($permission) {
                $parts = explode('-', $permission->name);
                // Formato esperado: "accion-modulo" -> agrupar por "modulo"
                return isset($parts[1]) ? $parts[1] : 'general';
            })
            ->sortKeys();

        $roles = Role::all();

        // Mapa: nombre_rol => [id_permiso1, id_permiso2, ...]
        $rolePermMap = [];
        foreach ($roles as $role) {
            $rolePermMap[$role->name] = $role->permissions->pluck('id')->toArray();
        }

        return view('adminlte.permissions.index', compact('permissions', 'roles', 'rolePermMap'));
    }

    /**
     * Crear nuevo permiso
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255|unique:permissions,name|regex:/^[a-z0-9\-]+$/',
            'module' => 'nullable|string|max:100',
        ], [
            'name.regex'  => 'El nombre solo puede contener minúsculas, números y guiones.',
            'name.unique' => 'Este permiso ya existe.',
        ]);

        Permission::create([
            'name'       => $request->name,
            'guard_name' => 'web',
        ]);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permiso '{$request->name}' creado exitosamente.");
    }

    /**
     * Eliminar permiso (removiéndolo primero de todos los roles)
     */
    public function destroy(Permission $permission)
    {
        try {
            DB::transaction(function () use ($permission) {
                // Remover el permiso de todos los roles que lo tengan
                $roles = Role::all();
                foreach ($roles as $role) {
                    if ($role->hasPermissionTo($permission)) {
                        $role->revokePermissionTo($permission);
                    }
                }

                // Eliminar relaciones residuales en la tabla pivot
                DB::table(config('permission.table_names.role_has_permissions', 'role_has_permissions'))
                    ->where('permission_id', $permission->id)
                    ->delete();

                $permission->delete();
            });

            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            return redirect()->route('admin.permissions.index')
                ->with('success', "Permiso '{$permission->name}' eliminado correctamente.");

        } catch (\Exception $e) {
            return redirect()->route('admin.permissions.index')
                ->with('error', "Error al eliminar: " . $e->getMessage());
        }
    }

    /**
     * Asignar o revocar un permiso individual a un rol (AJAX)
     */
    public function assign(Request $request)
    {
        $request->validate([
            'role'          => 'required|string|exists:roles,name',
            'permission_id' => 'required|integer|exists:permissions,id',
            'grant'         => 'required|boolean',
        ]);

        try {
            $role       = Role::where('name', $request->role)->first();
            $permission = Permission::findOrFail($request->permission_id);

            if ($request->grant) {
                if (!$role->hasPermissionTo($permission)) {
                    $role->givePermissionTo($permission);
                }
                $message = "Permiso '{$permission->name}' concedido a {$role->name}";
            } else {
                if ($role->hasPermissionTo($permission)) {
                    $role->revokePermissionTo($permission);
                }
                $message = "Permiso '{$permission->name}' revocado de {$role->name}";
            }

            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Asignar o revocar múltiples permisos a un rol (AJAX masivo)
     */
    public function assignBulk(Request $request)
    {
        $request->validate([
            'role'            => 'required|string|exists:roles,name',
            'permission_ids'  => 'required|array',
            'permission_ids.*' => 'integer|exists:permissions,id',
            'grant'           => 'required|boolean',
        ]);

        try {
            $role = Role::where('name', $request->role)->first();
            $permissionIds = $request->permission_ids;

            if ($request->grant) {
                // Unir permisos actuales + nuevos (sin duplicados)
                $currentIds = $role->permissions->pluck('id')->toArray();
                $allIds = array_unique(array_merge($currentIds, $permissionIds));
                $role->syncPermissions($allIds);
                $message = count($permissionIds) . " permisos concedidos a {$role->name}";
            } else {
                // Quitar los permisos enviados del rol
                $currentIds = $role->permissions->pluck('id')->toArray();
                $remainingIds = array_diff($currentIds, $permissionIds);
                $role->syncPermissions(array_values($remainingIds));
                $message = count($permissionIds) . " permisos revocados de {$role->name}";
            }

            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}