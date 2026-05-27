<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode('-', $permission->name);
            return count($parts) > 1 ? $parts[0] : 'general';
        });
        return view('adminlte.permissions.index', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name|regex:/^[a-z0-9-]+$/',
        ], [
            'name.regex' => 'El nombre solo puede contener letras minúsculas, números y guiones.',
            'name.unique' => 'Este permiso ya existe.',
        ]);

        Permission::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permiso "' . $request->name . '" creado exitosamente.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return back()->with('success', 'Permiso eliminado exitosamente.');
    }
}