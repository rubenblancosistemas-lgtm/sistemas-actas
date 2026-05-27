<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = \Spatie\Permission\Models\Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/i'
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
                'regex:/^[a-zA-Z0-9._%+-]+@elalto\.gob\.bo$/'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'
            ],
            'cargo' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s\.\,]+$/i'
            ],
            'unidad' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s\.\,\-]+$/i'
            ],
            'estado' => 'required|in:activo,inactivo',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'name.regex' => 'El nombre solo puede contener letras, espacios y tildes.',
            'email.required' => 'El correo institucional es obligatorio.',
            'email.regex' => 'El correo debe ser del dominio @elalto.gob.bo',
            'email.unique' => 'Este correo ya está registrado en el sistema.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula y un número.',
            'cargo.regex' => 'El cargo solo puede contener letras, números, puntos y comas.',
            'unidad.regex' => 'La unidad solo puede contener letras, números, puntos, comas y guiones.',
            'roles.required' => 'Debe seleccionar al menos un rol.',
            'roles.min' => 'Debe seleccionar al menos un rol.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);
        $user->syncRoles($validated['roles']);

        return redirect()->route('users.index')
            ->with('success', "✅ Usuario <strong>{$user->name}</strong> registrado exitosamente.");
    }

    public function show(User $user)
    {
        $user->load('roles');
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = \Spatie\Permission\Models\Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/i'
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
                'regex:/^[a-zA-Z0-9._%+-]+@elalto\.gob\.bo$/'
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'
            ],
            'cargo' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s\.\,]+$/i'
            ],
            'unidad' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s\.\,\-]+$/i'
            ],
            'estado' => 'required|in:activo,inactivo',
            'roles' => 'required|array|min:1',
'roles.*' => 'exists:roles,name', // ✅ Busca el NOMBRE (archivista, admin, etc.)
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'name.regex' => 'El nombre solo puede contener letras, espacios y tildes.',
            'email.required' => 'El correo institucional es obligatorio.',
            'email.regex' => 'El correo debe ser del dominio @elalto.gob.bo',
            'email.unique' => 'Este correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula y un número.',
            'cargo.regex' => 'El cargo solo puede contener letras, números, puntos y comas.',
            'unidad.regex' => 'La unidad solo puede contener letras, números, puntos, comas y guiones.',
            'roles.required' => 'Debe seleccionar al menos un rol.',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);
        $user->syncRoles($validated['roles']);

        return redirect()->route('users.index')
            ->with('success', "✅ Usuario <strong>{$user->name}</strong> actualizado exitosamente.");
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('users.index')
                ->with('success', "✅ Usuario eliminado correctamente.");
        } catch (\Exception $e) {
            return back()->with('error', '❌ No se puede eliminar el usuario.');
        }
    }

    public function toggleEstado(User $user)
    {
        $user->update([
            'estado' => $user->estado === 'activo' ? 'inactivo' : 'activo'
        ]);

        return back()->with('success', "✅ Estado del usuario actualizado.");
    }
}