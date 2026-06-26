@extends('layouts.app-moderno')

@section('title', 'Editar Documentación')

@section('css')
<style>
:root {
    --hc-p50: #eef2ff;
    --hc-p600: #4f46e5;
    --hc-p700: #4338ca;
    --hc-v600: #7c3aed;
    --hc-c50: #ecfdf5;
    --hc-c600: #059669;
    --hc-r50: #fef2f2;
    --hc-r600: #dc2626;
    --hc-b50: #eff6ff;
    --hc-b600: #2563eb;
    --hc-ink: #0f172a;
    --hc-ink2: #1e293b;
    --hc-ink3: #334155;
    --hc-ink4: #475569;
    --hc-ink5: #64748b;
    --hc-ink6: #94a3b8;
    --hc-surface: #ffffff;
    --hc-s2: #f8fafc;
    --hc-s3: #f1f5f9;
    --hc-border: #e2e8f0;
    --hc-border2: #cbd5e1;
    --hc-r-md: 10px;
    --hc-r-lg: 14px;
    --hc-r-xl: 20px;
    --hc-sh-md: 0 4px 14px rgba(0,0,0,.09);
}

.form-page {
    background: var(--hc-s2);
    min-height: 100vh;
    padding: 2rem;
}

.form-container {
    max-width: 900px;
    margin: 0 auto;
}

.form-header {
    background: linear-gradient(135deg, var(--hc-p600), var(--hc-v600));
    border-radius: var(--hc-r-xl);
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    position: relative;
    overflow: hidden;
}

.form-header::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,.1);
    border-radius: 50%;
}

.form-header h1 {
    font-size: 1.75rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
    position: relative;
    z-index: 1;
}

.form-header p {
    font-size: 0.875rem;
    opacity: 0.85;
    position: relative;
    z-index: 1;
}

.form-card {
    background: var(--hc-surface);
    border-radius: var(--hc-r-xl);
    padding: 2rem;
    box-shadow: var(--hc-sh-md);
    margin-bottom: 2rem;
}

.form-card h3 {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--hc-ink);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-card h3 i {
    color: var(--hc-p600);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--hc-ink2);
    margin-bottom: 0.5rem;
}

.form-label i {
    color: var(--hc-p600);
    margin-right: 0.25rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1.5px solid var(--hc-border);
    border-radius: var(--hc-r-md);
    font-size: 0.875rem;
    color: var(--hc-ink);
    background: var(--hc-surface);
    transition: all 0.2s;
    font-family: inherit;
}

.form-control:focus {
    outline: none;
    border-color: var(--hc-p600);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.form-control.is-invalid {
    border-color: var(--hc-r600);
}

.form-control.is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
}

.invalid-feedback {
    display: block;
    color: var(--hc-r600);
    font-size: 0.75rem;
    margin-top: 0.25rem;
}

.form-text {
    font-size: 0.75rem;
    color: var(--hc-ink5);
    margin-top: 0.25rem;
}

textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

select.form-control {
    cursor: pointer;
}

.file-upload {
    border: 2px dashed var(--hc-border2);
    border-radius: var(--hc-r-lg);
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    background: var(--hc-s2);
}

.file-upload:hover {
    border-color: var(--hc-p600);
    background: var(--hc-p50);
}

.file-upload i {
    font-size: 2rem;
    color: var(--hc-p600);
    margin-bottom: 0.5rem;
}

.file-upload p {
    font-size: 0.875rem;
    color: var(--hc-ink4);
    margin: 0;
}

.file-upload small {
    font-size: 0.75rem;
    color: var(--hc-ink6);
}

.file-input {
    display: none;
}

.current-file {
    background: var(--hc-b50);
    border: 1px solid var(--hc-b600);
    border-radius: var(--hc-r-md);
    padding: 0.75rem 1rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.current-file i {
    color: var(--hc-b600);
}

.current-file a {
    color: var(--hc-b600);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.875rem;
}

.current-file a:hover {
    text-decoration: underline;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    padding-top: 1.5rem;
    border-top: 1px solid var(--hc-border);
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: var(--hc-r-md);
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
}

.btn-secondary {
    background: var(--hc-s3);
    color: var(--hc-ink4);
    border: 1px solid var(--hc-border);
}

.btn-secondary:hover {
    background: var(--hc-border);
}

.btn-primary {
    background: linear-gradient(135deg, var(--hc-p600), var(--hc-v600));
    color: white;
}

.btn-primary:hover {
    opacity: 0.9;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.btn-danger {
    background: var(--hc-r600);
    color: white;
}

.btn-danger:hover {
    background: #b91c1c;
}

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.checkbox-group input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: var(--hc-p600);
}

.checkbox-group label {
    font-size: 0.875rem;
    color: var(--hc-ink3);
    cursor: pointer;
    margin: 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: var(--hc-s2);
    border-radius: var(--hc-r-md);
    padding: 1rem;
    text-align: center;
}

.stat-card i {
    font-size: 1.5rem;
    color: var(--hc-p600);
    margin-bottom: 0.5rem;
}

.stat-card h4 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--hc-ink);
    margin: 0.25rem 0;
}

.stat-card p {
    font-size: 0.75rem;
    color: var(--hc-ink5);
    margin: 0;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column-reverse;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection

@section('contenido')
<div class="form-page">
    <div class="form-container">
        
        {{-- Header --}}
        <div class="form-header">
            <h1><i class="bi bi-pencil-square me-2"></i>Editar Documentación</h1>
            <p>Modifica la información del documento: {{ Str::limit($documentacion->titulo, 50) }}</p>
        </div>

        {{-- Estadísticas --}}
        <div class="stats-grid">
            <div class="stat-card">
                <i class="bi bi-eye"></i>
                <h4>{{ number_format($documentacion->vistas) }}</h4>
                <p>Visualizaciones</p>
            </div>
            <div class="stat-card">
                <i class="bi bi-calendar"></i>
                <h4>{{ $documentacion->created_at->format('d/m/Y') }}</h4>
                <p>Creado</p>
            </div>
            <div class="stat-card">
                <i class="bi bi-clock"></i>
                <h4>{{ $documentacion->updated_at->diffForHumans() }}</h4>
                <p>Actualizado</p>
            </div>
        </div>

        {{-- Formulario --}}
        <form action="{{ route('admin.documentacion.update', $documentacion) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Información Básica --}}
            <div class="form-card">
                <h3><i class="bi bi-info-circle"></i>Información Básica</h3>

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-card-heading"></i>
                        Título <span style="color: var(--hc-r600);">*</span>
                    </label>
                    <input type="text" 
                           name="titulo" 
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $documentacion->titulo) }}"
                           required>
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-text-paragraph"></i>
                        Descripción
                    </label>
                    <textarea name="descripcion" 
                              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $documentacion->descripcion) }}</textarea>
                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-collection"></i>
                            Tipo de Documento <span style="color: var(--hc-r600);">*</span>
                        </label>
                        <select name="tipo" 
                                class="form-control @error('tipo') is-invalid @enderror"
                                required>
                            @foreach($tipos as $key => $label)
                                <option value="{{ $key }}" {{ old('tipo', $documentacion->tipo) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('tipo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-folder"></i>
                            Categoría <span style="color: var(--hc-r600);">*</span>
                        </label>
                        <select name="categoria" 
                                class="form-control @error('categoria') is-invalid @enderror"
                                required>
                            @foreach($categorias as $key => $label)
                                <option value="{{ $key }}" {{ old('categoria', $documentacion->categoria) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-shield-check"></i>
                            Rol Requerido
                        </label>
                        <select name="rol_requerido" 
                                class="form-control @error('rol_requerido') is-invalid @enderror">
                            <option value="all" {{ old('rol_requerido', $documentacion->rol_requerido) === 'all' ? 'selected' : '' }}>
                                Todos los usuarios
                            </option>
                            @foreach($roles as $role)
                                @if($role !== 'all')
                                    <option value="{{ $role }}" {{ old('rol_requerido', $documentacion->rol_requerido) === $role ? 'selected' : '' }}>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('rol_requerido')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-sort-numeric-down"></i>
                            Orden de Visualización
                        </label>
                        <input type="number" 
                               name="orden" 
                               class="form-control @error('orden') is-invalid @enderror"
                               value="{{ old('orden', $documentacion->orden) }}"
                               min="0">
                        @error('orden')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" 
                               name="activo" 
                               id="activo" 
                               value="1"
                               {{ old('activo', $documentacion->activo) ? 'checked' : '' }}>
                        <label for="activo">
                            Documento activo (visible en el Centro de Ayuda)
                        </label>
                    </div>
                </div>
            </div>

            {{-- Archivos --}}
            <div class="form-card">
                <h3><i class="bi bi-paperclip"></i>Archivos</h3>

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-file-earmark-pdf"></i>
                        Archivo PDF/Documento
                    </label>
                    
                    @if($documentacion->archivo_path)
                        <div class="current-file">
                            <i class="bi bi-file-earmark-check"></i>
                            <span style="flex: 1; color: var(--hc-ink3);">Archivo actual cargado</span>
                            <a href="{{ Storage::url($documentacion->archivo_path) }}" target="_blank">
                                <i class="bi bi-eye"></i> Ver archivo
                            </a>
                        </div>
                    @endif
                    
                    <label for="archivo" class="file-upload" style="margin-top: 0.5rem;">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <p><strong>Subir nuevo archivo</strong> (reemplaza el actual)</p>
                        <small>PDF, DOC, DOCX · Máximo 10MB</small>
                    </label>
                    
                    <input type="file" 
                           name="archivo" 
                           id="archivo"
                           class="file-input"
                           accept=".pdf,.doc,.docx">
                    
                    <div id="archivo-preview" style="margin-top: 0.5rem;"></div>
                    
                    @error('archivo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-play-circle"></i>
                        URL del Video
                    </label>
                    <input type="url" 
                           name="video_url" 
                           class="form-control @error('video_url') is-invalid @enderror"
                           value="{{ old('video_url', $documentacion->video_url) }}"
                           placeholder="https://www.youtube.com/watch?v=...">
                    @error('video_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-image"></i>
                        Thumbnail/Imagen
                    </label>
                    
                    @if($documentacion->thumbnail_path)
                        <div style="margin-bottom: 0.5rem;">
                            <img src="{{ Storage::url($documentacion->thumbnail_path) }}" 
                                 style="max-width: 200px; border-radius: 8px; border: 1px solid var(--hc-border);">
                        </div>
                    @endif
                    
                    <label for="thumbnail" class="file-upload">
                        <i class="bi bi-image"></i>
                        <p><strong>Subir nueva imagen</strong> (reemplaza la actual)</p>
                        <small>JPG, PNG, WEBP · Máximo 2MB</small>
                    </label>
                    
                    <input type="file" 
                           name="thumbnail" 
                           id="thumbnail"
                           class="file-input"
                           accept="image/jpeg,image/png,image/webp">
                    
                    <div id="thumbnail-preview" style="margin-top: 0.5rem;"></div>
                    
                    @error('thumbnail')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Acciones --}}
            <div class="form-actions">
                <button type="button" 
                        class="btn btn-danger"
                        onclick="confirmDelete()">
                    <i class="bi bi-trash"></i>
                    Eliminar
                </button>
                <a href="{{ route('documentacion.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i>
                    Guardar Cambios
                </button>
            </div>
        </form>

        {{-- Formulario de eliminación oculto --}}
        <form id="delete-form" 
              action="{{ route('admin.documentacion.destroy', $documentacion) }}" 
              method="POST" 
              style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

<script>
function confirmDelete() {
    if (confirm('¿Estás seguro de que deseas eliminar este documento? Esta acción no se puede deshacer.')) {
        document.getElementById('delete-form').submit();
    }
}

// Preview de archivo
document.getElementById('archivo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('archivo-preview');
    
    if (file) {
        preview.innerHTML = `
            <div class="current-file">
                <i class="bi bi-file-earmark-check"></i>
                <span style="flex: 1; color: var(--hc-ink3);">${file.name}</span>
                <span style="color: var(--hc-ink5); font-size: 0.75rem;">${(file.size / 1024 / 1024).toFixed(2)} MB</span>
            </div>
        `;
    }
});

// Preview de thumbnail
document.getElementById('thumbnail').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('thumbnail-preview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" 
                     style="max-width: 200px; border-radius: 8px; border: 1px solid var(--hc-border);">
            `;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection