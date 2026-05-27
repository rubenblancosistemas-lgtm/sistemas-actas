<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    /**
     * Mostrar la página de configuración del sistema
     */
    public function index()
    {
        return view('adminlte.settings.index');
    }

    /**
     * Actualizar configuración del tema
     */
    public function updateTheme(Request $request)
    {
        $validated = $request->validate([
            'theme' => 'required|in:light,dark',
            'followSystem' => 'required|boolean'
        ]);

        // Guardar en sesión o base de datos si lo deseas
        session([
            'theme' => $validated['theme'],
            'followSystem' => $validated['followSystem']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Configuración actualizada correctamente'
        ]);
    }
}
