@extends('layouts.app-moderno')

@section('title', 'Nueva Documentación')

@section('css')
<style>
.create-page{background:#f8fafc;min-height:100%;padding:2rem;}
.create-header{background:linear-gradient(135deg,#4f46e5 0%,#7c3aed 100%);border-radius:20px;padding:2rem;color:white;margin-bottom:2rem;position:relative;overflow:hidden;}
.create-header::before{content:'';position:absolute;top:-50px;right:-50px;width:200px;height:200px;background:rgba(255,255,255,0.1);border-radius:50%;}
.create-header h1{font-size:1.75rem;font-weight:800;margin-bottom:0.5rem;}
.create-header p{opacity:0.85;font-size:0.9rem;margin:0;}
.create-card{background:white;border-radius:16px;padding:2rem;box-shadow:0 2px 10px rgba(0,0,0,0.04);margin-bottom:1.5rem;}
.create-card-title{font-size:1.05rem;font-weight:700;color:#0f172a;margin-bottom:1.25rem;display:flex;align-items:center;gap:8px;}
.create-card-title i{color:#4f46e5;font-size:1.1rem;}
.form-label-custom{font-size:0.825rem;font-weight:600;color:#334155;margin-bottom:0.4rem;display:block;}
.form-label-custom i{color:#64748b;margin-right:6px;}
.form-control-custom,.form-select-custom{border:1.5px solid #e2e8f0;border-radius:10px;padding:0.6rem 0.9rem;font-size:0.875rem;transition:all 0.2s;width:100%;}
.form-control-custom:focus,.form-select-custom:focus{border-color:#818cf8;box-shadow:0 0 0 3px rgba(129,140,248,0.15);outline:none;}
.preview-thumb{max-width:200px;max-height:200px;border-radius:12px;border:1.5px solid #e2e8f0;margin-top:0.75rem;display:none;}
.file-upload-area{border:2px dashed #cbd5e1;border-radius:12px;padding:2rem;text-align:center;cursor:pointer;transition:all 0.2s;background:#f8fafc;}
.file-upload-area:hover{border-color:#818cf8;background:#eef2ff;}
.file-upload-area.dragover{border-color:#4f46e5;background:#eef2ff;transform:scale(1.02);}
.file-upload-icon{font-size:2.5rem;color:#94a3b8;margin-bottom:0.5rem;}
.file-upload-text{font-weight:600;color:#334155;margin-bottom:0.25rem;}
.file-upload-hint{font-size:0.8rem;color:#64748b;}
.btn-submit{background:linear-gradient(135deg,#4f46e5 0%,#7c3aed 100%);color:white;padding:0.75rem 2rem;border:none;border-radius:12px;font-weight:600;font-size:0.9rem;transition:all 0.2s;cursor:pointer;}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(79,70,229,0.35);}
.btn-cancel{background:white;color:#475569;padding:0.75rem 2rem;border:1.5px solid #e2e8f0;border-radius:12px;font-weight:600;font-size:0.9rem;transition:all 0.2s;text-decoration:none;display:inline-block;cursor:pointer;}
.btn-cancel:hover{background:#f1f5f9;}
.required-mark{color:#ef4444;margin-left:3px;}
.file-selected{background:#ecfdf5;border:1.5px solid #a7f3d0;border-radius:10px;padding:0.75rem 1rem;margin-top:0.75rem;display:none;align-items:center;gap:0.75rem;}
.file-selected.show{display:flex;}
.file-selected-icon{width:32px;height:32px;background:#10b981;border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;}
.file-selected-name{flex:1;font-size:0.85rem;color:#065f46;font-weight:500;word-break:break-all;}
.file-selected-remove{background:#fee2e2;color:#dc2626;border:none;border-radius:6px;padding:4px 8px;cursor:pointer;font-size:0.75rem;font-weight:600;}
.file-selected-remove:hover{background:#fecaca;}
</style>
@endsection

@section('contenido')
<div class="create-page">
    <div class="create-header">
        <h1><i class="bi bi-plus-circle-fill me-2"></i>Nueva Documentación</h1>
        <p>Crea un nuevo recurso de ayuda para los usuarios del sistema</p>
    </div>

    <form action="{{ route('admin.documentacion.store') }}" method="POST" enctype="multipart/form-data" id="createDocForm">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">

                <div class="create-card">
                    <h3 class="create-card-title">
                        <i class="bi bi-info-circle-fill"></i>
                        Información Básica
                    </h3>

                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-pencil"></i>
                            Título <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               name="titulo" 
                               class="form-control form-control-custom @error('titulo') is-invalid @enderror"
                               value="{{ old('titulo') }}"
                               placeholder="Ej: Cómo crear un nuevo trámite"
                               required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-text-paragraph"></i>
                            Descripción
                        </label>
                        <textarea name="descripcion" 
                                  class="form-control form-control-custom @error('descripcion') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Describe brevemente el contenido de este recurso...">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label-custom">
                                <i class="bi bi-card-list"></i>
                                Tipo <span class="required-mark">*</span>
                            </label>
                            <select name="tipo" 
                                    id="tipoSelect"
                                    class="form-select form-select-custom @error('tipo') is-invalid @enderror"
                                    required>
                                <option value="">Selecciona un tipo</option>
                                @foreach($tipos as $value => $label)
                                    <option value="{{ $value }}" {{ old('tipo') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label-custom">
                                <i class="bi bi-folder"></i>
                                Categoría <span class="required-mark">*</span>
                            </label>
                            <select name="categoria" 
                                    class="form-select form-select-custom @error('categoria') is-invalid @enderror"
                                    required>
                                <option value="">Selecciona una categoría</option>
                                @foreach($categorias as $value => $label)
                                    <option value="{{ $value }}" {{ old('categoria') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="create-card">
                    <h3 class="create-card-title">
                        <i class="bi bi-cloud-upload-fill"></i>
                        Archivos
                    </h3>

                    <div class="mb-4">
                        <label class="form-label-custom">
                            <i class="bi bi-file-earmark-pdf"></i>
                            Archivo PDF/Documento
                        </label>
                        <div class="file-upload-area" id="archivoDropArea">
                            <div class="file-upload-icon">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </div>
                            <div class="file-upload-text">Haz clic para subir o arrastra el archivo aquí</div>
                            <div class="file-upload-hint">PDF, DOC, DOCX · Máximo 10MB</div>
                            <input type="file" 
                                   name="archivo" 
                                   id="archivoInput"
                                   class="d-none"
                                   accept=".pdf,.doc,.docx,.docm,.xls,.xlsx">
                        </div>
                        <div id="archivoSelected" class="file-selected">
                            <div class="file-selected-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="file-selected-name" id="archivoName"></div>
                            <button type="button" class="file-selected-remove" onclick="clearArchivo()">
                                <i class="bi bi-x"></i> Eliminar
                            </button>
                        </div>
                        @error('archivo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="videoUrlField" style="display:none;">
                        <label class="form-label-custom">
                            <i class="bi bi-youtube"></i>
                            URL del Video (opcional)
                        </label>
                        <input type="url" 
                               name="video_url" 
                               class="form-control form-control-custom @error('video_url') is-invalid @enderror"
                               value="{{ old('video_url') }}"
                               placeholder="https://www.youtube.com/watch?v=...">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> YouTube, Vimeo u otros servicios de video
                        </small>
                        @error('video_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-image"></i>
                            Thumbnail/Imagen (opcional)
                        </label>
                        <div class="file-upload-area" id="thumbnailDropArea" style="max-width:300px;">
                            <div class="file-upload-icon">
                                <i class="bi bi-image"></i>
                            </div>
                            <div class="file-upload-text">Subir imagen de portada</div>
                            <div class="file-upload-hint">JPG, PNG, WEBP · Máximo 2MB</div>
                            <input type="file" 
                                   name="thumbnail" 
                                   id="thumbnailInput"
                                   class="d-none"
                                   accept="image/*">
                        </div>
                        <img id="thumbnailPreview" class="preview-thumb">
                        <div id="thumbnailSelected" class="file-selected">
                            <div class="file-selected-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="file-selected-name" id="thumbnailName"></div>
                            <button type="button" class="file-selected-remove" onclick="clearThumbnail()">
                                <i class="bi bi-x"></i> Eliminar
                            </button>
                        </div>
                        @error('thumbnail')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="create-card">
                    <h3 class="create-card-title">
                        <i class="bi bi-gear-fill"></i>
                        Opciones
                    </h3>

                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-shield-check"></i>
                            Rol Requerido
                        </label>
                        <select name="rol_requerido" class="form-select form-select-custom">
                            @foreach($roles as $rol)
                                <option value="{{ $rol }}" {{ old('rol_requerido', 'all') == $rol ? 'selected' : '' }}>
                                    {{ ucfirst($rol) }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Quiénes pueden ver este documento</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-sort-numeric-down"></i>
                            Orden
                        </label>
                        <input type="number" 
                               name="orden" 
                               class="form-control form-control-custom"
                               value="{{ old('orden', 0) }}"
                               min="0">
                    </div>

                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="activo" 
                               id="activoCheck" 
                               value="1" 
                               {{ old('activo', 1) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activoCheck">
                            <strong>Publicado</strong>
                            <small class="d-block text-muted">Visible para los usuarios</small>
                        </label>
                    </div>
                </div>

                <div class="create-card">
                    <div class="d-flex flex-column gap-2">
                        <button type="submit" class="btn btn-submit w-100">
                            <i class="bi bi-check-circle me-2"></i>
                            Crear Documentación
                        </button>
                        <a href="{{ route('documentacion.index') }}" class="btn btn-cancel w-100 text-center">
                            <i class="bi bi-x-circle me-2"></i>
                            Cancelar
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    var tipoSelect = document.getElementById('tipoSelect');
    var videoUrlField = document.getElementById('videoUrlField');
    
    function toggleFieldsByType() {
        if (!tipoSelect) return;
        var tipo = tipoSelect.value;
        if (videoUrlField) {
            videoUrlField.style.display = (tipo === 'video') ? 'block' : 'none';
        }
    }
    
    if (tipoSelect) {
        tipoSelect.addEventListener('change', toggleFieldsByType);
        toggleFieldsByType();
    }

    setupFileUpload('archivoDropArea', 'archivoInput', 'archivoSelected', 'archivoName', showArchivoPreview);
    setupFileUpload('thumbnailDropArea', 'thumbnailInput', 'thumbnailSelected', 'thumbnailName', showThumbnailPreview);
});

function setupFileUpload(dropAreaId, inputId, selectedId, nameId, previewCallback) {
    var dropArea = document.getElementById(dropAreaId);
    var input = document.getElementById(inputId);
    var selectedDiv = document.getElementById(selectedId);
    var nameSpan = document.getElementById(nameId);
    
    if (!dropArea || !input) return;
    
    dropArea.addEventListener('click', function() {
        input.click();
    });
    
    input.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            handleFile(e.target.files[0], selectedDiv, nameSpan, previewCallback);
        }
    });
    
    dropArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropArea.classList.add('dragover');
    });
    
    dropArea.addEventListener('dragleave', function() {
        dropArea.classList.remove('dragover');
    });
    
    dropArea.addEventListener('drop', function(e) {
        e.preventDefault();
        dropArea.classList.remove('dragover');
        if (e.dataTransfer.files && e.dataTransfer.files[0]) {
            input.files = e.dataTransfer.files;
            handleFile(e.dataTransfer.files[0], selectedDiv, nameSpan, previewCallback);
        }
    });
}

function handleFile(file, selectedDiv, nameSpan, previewCallback) {
    if (!file) return;
    
    nameSpan.textContent = file.name;
    selectedDiv.classList.add('show');
    
    if (previewCallback) {
        previewCallback(file);
    }
}

function showArchivoPreview(file) {
    console.log('Archivo seleccionado:', file.name);
}

function showThumbnailPreview(file) {
    var preview = document.getElementById('thumbnailPreview');
    if (!preview) return;
    
    if (file && file.type.startsWith('image/')) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

function clearArchivo() {
    var input = document.getElementById('archivoInput');
    var selectedDiv = document.getElementById('archivoSelected');
    if (input) input.value = '';
    if (selectedDiv) selectedDiv.classList.remove('show');
}

function clearThumbnail() {
    var input = document.getElementById('thumbnailInput');
    var selectedDiv = document.getElementById('thumbnailSelected');
    var preview = document.getElementById('thumbnailPreview');
    if (input) input.value = '';
    if (selectedDiv) selectedDiv.classList.remove('show');
    if (preview) {
        preview.style.display = 'none';
        preview.src = '';
    }
}
</script>
@endsection