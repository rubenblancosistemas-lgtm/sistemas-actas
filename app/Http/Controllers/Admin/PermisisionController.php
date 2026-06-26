<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class PermissionController extends Controller
{
    public function index()
    {
        // Obtener todos los permisos agrupados por módulo
        $permissions = Permission::all()
            ->groupBy(function($permission) {
                // Extraer el módulo del nombre del permiso (ej: "view-contratos" -> "contratos")
                $parts = explode('-', $permission->name);
                return $parts[1] ?? 'general';
            })
            ->sortKeys();

        // Obtener todos los roles
        $roles = Role::all();

        // Crear mapa de permisos por rol
        $rolePermMap = [];
        foreach ($roles as $role) {
            $rolePermMap[$role->name] = $role->permissions->pluck('id')->toArray();
        }

        return view('adminlte.permissions.index', compact('permissions', 'roles', 'rolePermMap'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name',
            'module' => 'nullable|string',
        ]);

        Permission::create([
            'name' => $request->name,
            // 'guard_name' => 'web', // opcional
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permiso '{$request->name}' creado exitosamente.");
    }

    public function destroy(Permission $permission)
    {
        $name = $permission->name;
        $permission->delete();

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permiso '{$name}' eliminado exitosamente.");
    }

    /**
     * Asignar o revocar un permiso a un rol (AJAX)
     */
    public function assign(Request $request)
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name',
            'permission_id' => 'required|integer|exists:permissions,id',
            'grant' => 'required|boolean',
        ]);

        $role = Role::where('name', $request->role)->first();
        $permission = Permission::find($request->permission_id);

        if ($request->grant) {
            // Conceder permiso
            if (!$role->hasPermissionTo($permission)) {
                $role->givePermissionTo($permission);
            }
            $message = "Permiso concedido";
        } else {
            // Revocar permiso
            if ($role->hasPermissionTo($permission)) {
                $role->revokePermissionTo($permission);
            }
            $message = "Permiso revocado";
        }

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    /**
     * Asignar o revocar múltiples permisos a un rol (AJAX)
     */
    public function assignBulk(Request $request)
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name',
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'integer|exists:permissions,id',
            'grant' => 'required|boolean',
        ]);

        $role = Role::where('name', $request->role)->first();
        $permissionIds = $request->permission_ids;

        if ($request->grant) {
            // Conceder todos los permisos
            $role->syncPermissions(array_merge($role->permissions->pluck('id')->toArray(), $permissionIds));
            $message = count($permissionIds) . " permisos concedidos";
        } else {
            // Revocar todos los permisos
            $role->syncPermissions($role->permissions->pluck('id')->diff($permissionIds)->toArray());
            $message = count($permissionIds) . " permisos revocados";
        }

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }
}