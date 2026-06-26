<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Mostrar el formulario de edición de perfil
     */
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Actualizar el perfil del usuario
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.edit')
            ->with('success', 'Perfil actualizado correctamente');
    }

    /**
     * Actualizar solo el avatar del usuario
     */
    public function updateAvatar(Request $request)
    {
        $user = Auth::user();

        if ($request->hasFile('avatar')) {
            $request->validate([
                'avatar' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            ]);

            if ($user->foto && !in_array($user->foto, ['AVATAR DE DIGITALIZACION.png', 'AVATAR_REGISTRO.png'])) {
                Storage::disk('public')->delete('avatars/' . $user->foto);
            }

            $file = $request->file('avatar');
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->extension();
            $file->storeAs('avatars', $filename, 'public');

            $user->foto = $filename;
            $user->save();

            return response()->json([
                'success' => true,
                'foto' => $filename,
                'url' => asset('storage/avatars/' . $filename)
            ]);

        } elseif ($request->foto) {
            $request->validate([
                'foto' => 'required|string',
            ]);

            if ($user->foto && !in_array($user->foto, ['AVATAR DE DIGITALIZACION.png', 'AVATAR_REGISTRO.png'])) {
                Storage::disk('public')->delete('avatars/' . $user->foto);
            }

            $user->foto = $request->foto;
            $user->save();

            return response()->json([
                'success' => true,
                'foto' => $request->foto,
                'url' => asset('imagenes/avatars/' . $request->foto)
            ]);
        }

        return response()->json([
            'success' => false, 
            'message' => 'No se proporcionó ningún avatar'
        ], 400);
    }

    /**
     * Contador de notificaciones
     */
    public function notificationsCount()
    {
        return response()->json(['count' => 0]);
    }
}