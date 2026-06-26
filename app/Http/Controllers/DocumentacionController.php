<?php

namespace App\Http\Controllers;

use App\Models\Documentacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentacionController extends Controller
{
    public function index(Request $request)
    {
        $rolUsuario = auth()->user()->getRoleNames()->first() ?? 'user';
        
        $categorias = [
            'contratos' => 'Contratos',
            'tramites' => 'Trámites',
            'actas' => 'Actas de Entrega',
            'reportes' => 'Reportes',
            'usuarios' => 'Gestión de Usuarios',
            'general' => 'General',
        ];

        $categoriaSeleccionada = $request->get('categoria', 'all');
        $tipoFiltro = $request->get('tipo', 'all');
        $busqueda = $request->get('busqueda', '');

        $query = Documentacion::query()
            ->activos()
            ->paraRol($rolUsuario)
            ->orderBy('categoria')
            ->orderBy('orden')
            ->orderBy('created_at', 'desc');

        if ($categoriaSeleccionada && $categoriaSeleccionada !== 'all') {
            $query->where('categoria', $categoriaSeleccionada);
        }

        if ($tipoFiltro && $tipoFiltro !== 'all') {
            $query->where('tipo', $tipoFiltro);
        }

        if ($busqueda) {
            $query->where(function($q) use ($busqueda) {
                $q->where('titulo', 'LIKE', "%{$busqueda}%")
                  ->orWhere('descripcion', 'LIKE', "%{$busqueda}%");
            });
        }

        $documentacion = $query->paginate(12);

        // Estadísticas
        $totalManuales = Documentacion::where('tipo', 'manual')->activos()->paraRol($rolUsuario)->count();
        $totalVideos = Documentacion::where('tipo', 'video')->activos()->paraRol($rolUsuario)->count();
        $totalTutoriales = Documentacion::where('tipo', 'tutorial')->activos()->paraRol($rolUsuario)->count();
        $totalDocumentos = Documentacion::activos()->paraRol($rolUsuario)->count();
        $totalFaqs = Documentacion::where('tipo', 'faq')->activos()->paraRol($rolUsuario)->count();

        // Documentos vistos recientemente (session)
        $recientes = session('documentacion_vistos', []);
        $documentosRecientes = [];
        if (!empty($recientes)) {
            $documentosRecientes = Documentacion::whereIn('id', array_reverse($recientes))
                ->activos()
                ->paraRol($rolUsuario)
                ->get();
        }

        return view('documentacion.index', compact(
            'documentacion',
            'categorias',
            'categoriaSeleccionada',
            'tipoFiltro',
            'busqueda',
            'totalManuales',
            'totalVideos',
            'totalTutoriales',
            'totalDocumentos',
            'totalFaqs',
            'documentosRecientes'
        ));
    }

    public function show(Documentacion $documentacion)
    {
        // Verificar permisos por rol
        $rolUsuario = auth()->user()->getRoleNames()->first() ?? 'user';
        
        if ($documentacion->rol_requerido && $documentacion->rol_requerido !== 'all') {
            if ($documentacion->rol_requerido !== $rolUsuario && !auth()->user()->hasRole('admin')) {
                abort(403, 'No tienes permiso para ver este contenido');
            }
        }

        // Incrementar contador de vistas
        $documentacion->incrementarVista();

        // Guardar en sesión como visto recientemente
        $vistos = session('documentacion_vistos', []);
        $vistos[] = $documentacion->id;
        $vistos = array_unique(array_values($vistos));
        // Mantener solo los últimos 10
        $vistos = array_slice($vistos, -10);
        session(['documentacion_vistos' => $vistos]);

        // Documentos relacionados
        $relacionados = Documentacion::activos()
            ->paraRol($rolUsuario)
            ->where('categoria', $documentacion->categoria)
            ->where('id', '!=', $documentacion->id)
            ->orderBy('vistas', 'desc')
            ->limit(4)
            ->get();

        return view('documentacion.show', compact('documentacion', 'relacionados'));
    }

    public function buscar(Request $request)
    {
        $query = $request->get('q');
        
        $resultados = Documentacion::activos()
            ->paraRol(auth()->user()->getRoleNames()->first() ?? 'user')
            ->where(function($q) use ($query) {
                $q->where('titulo', 'LIKE', "%{$query}%")
                  ->orWhere('descripcion', 'LIKE', "%{$query}%");
            })
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $resultados
        ]);
    }

    // Métodos para admin (CRUD)
    public function create()
    {
        $this->authorize('admin');
        
        $tipos = [
            'manual' => 'Manual/Documento',
            'video' => 'Video Tutorial',
            'tutorial' => 'Tutorial Paso a Paso',
            'faq' => 'Pregunta Frecuente',
        ];

        $categorias = [
            'contratos' => 'Contratos',
            'tramites' => 'Trámites',
            'actas' => 'Actas de Entrega',
            'reportes' => 'Reportes',
            'usuarios' => 'Gestión de Usuarios',
            'general' => 'General',
        ];

        $roles = ['all', 'admin', 'user', 'guest'];

        return view('documentacion.admin.create', compact('tipos', 'categorias', 'roles'));
    }

    public function store(Request $request)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:manual,video,tutorial,faq',
            'rol_requerido' => 'nullable|in:all,admin,user,guest',
            'categoria' => 'required|string',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,docm,xls,xlsx,ppt,pptx|max:10240',
            'video_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'orden' => 'integer|min:0',
            'activo' => 'boolean',
        ]);

        if ($request->hasFile('archivo')) {
            $validated['archivo_path'] = $request->file('archivo')->store('documentacion/archivos', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_path'] = $request->file('thumbnail')->store('documentacion/thumbnails', 'public');
        }

        $validated['activo'] = $validated['activo'] ?? true;
        $validated['vistas'] = 0;

        Documentacion::create($validated);

        return redirect()->route('documentacion.index')
            ->with('success', 'Documentación creada correctamente');
    }

    public function edit(Documentacion $documentacion)
    {
        $this->authorize('admin');
        
        $tipos = [
            'manual' => 'Manual/Documento',
            'video' => 'Video Tutorial',
            'tutorial' => 'Tutorial Paso a Paso',
            'faq' => 'Pregunta Frecuente',
        ];

        $categorias = [
            'contratos' => 'Contratos',
            'tramites' => 'Trámites',
            'actas' => 'Actas de Entrega',
            'reportes' => 'Reportes',
            'usuarios' => 'Gestión de Usuarios',
            'general' => 'General',
        ];

        $roles = ['all', 'admin', 'user', 'guest'];

        return view('documentacion.admin.edit', compact('documentacion', 'tipos', 'categorias', 'roles'));
    }

    public function update(Request $request, Documentacion $documentacion)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:manual,video,tutorial,faq',
            'rol_requerido' => 'nullable|in:all,admin,user,guest',
            'categoria' => 'required|string',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,docm,xls,xlsx,ppt,pptx|max:10240',
            'video_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'orden' => 'integer|min:0',
            'activo' => 'boolean',
        ]);

        if ($request->hasFile('archivo')) {
            if ($documentacion->archivo_path) {
                Storage::disk('public')->delete($documentacion->archivo_path);
            }
            $validated['archivo_path'] = $request->file('archivo')->store('documentacion/archivos', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            if ($documentacion->thumbnail_path) {
                Storage::disk('public')->delete($documentacion->thumbnail_path);
            }
            $validated['thumbnail_path'] = $request->file('thumbnail')->store('documentacion/thumbnails', 'public');
        }

        $documentacion->update($validated);

        return redirect()->route('documentacion.index')
            ->with('success', 'Documentación actualizada correctamente');
    }

    public function destroy(Documentacion $documentacion)
    {
        $this->authorize('admin');

        if ($documentacion->archivo_path) {
            Storage::disk('public')->delete($documentacion->archivo_path);
        }
        if ($documentacion->thumbnail_path) {
            Storage::disk('public')->delete($documentacion->thumbnail_path);
        }

        $documentacion->delete();

        return redirect()->route('documentacion.index')
            ->with('success', 'Documentación eliminada correctamente');
    }
}