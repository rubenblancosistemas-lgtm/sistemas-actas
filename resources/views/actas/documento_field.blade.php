{{-- resources/views/actas/documento_field.blade.php --}}
<div class="documento-item card mb-3 border border-light shadow-sm">
    <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h6 class="mb-0 fw-bold text-secondary">
                <i class="bi bi-file-earmark-text me-2"></i>Documento #<span class="doc-number">{{ $index + 1 }}</span>
            </h6>
            @if($index > 0)
            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="eliminarDocumento(this)">
                <i class="bi bi-trash3 me-1"></i>Eliminar
            </button>
            @endif
        </div>

        <div class="row g-3">
            <!-- Tipo de Documento -->
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Tipo de Documento *</label>
                <select name="documentos[{{ $index }}][tipo_documento]" 
                        class="form-select @error('documentos.'.$index.'.tipo_documento') is-invalid @enderror" required>
                    <option value="">Seleccione tipo...</option>
                    <option value="CONTRATO ADMINISTRATIVO" {{ old('documentos.'.$index.'.tipo_documento') == 'CONTRATO ADMINISTRATIVO' ? 'selected' : '' }}>Contrato Administrativo</option>
                    <option value="CONTRATO MODIFICATORIO" {{ old('documentos.'.$index.'.tipo_documento') == 'CONTRATO MODIFICATORIO' ? 'selected' : '' }}>Contrato Modificatorio</option>
                    <option value="RESOLUCIÓN ADMINISTRATIVA" {{ old('documentos.'.$index.'.tipo_documento') == 'RESOLUCIÓN ADMINISTRATIVA' ? 'selected' : '' }}>Resolución Administrativa</option>
                    <option value="RESOLUCIÓN TÉCNICA" {{ old('documentos.'.$index.'.tipo_documento') == 'RESOLUCIÓN TÉCNICA' ? 'selected' : '' }}>Resolución Técnica</option>
                    <option value="INFORME" {{ old('documentos.'.$index.'.tipo_documento') == 'INFORME' ? 'selected' : '' }}>Informe</option>
                    <option value="EXPEDIENTE ADMINISTRATIVO" {{ old('documentos.'.$index.'.tipo_documento') == 'EXPEDIENTE ADMINISTRATIVO' ? 'selected' : '' }}>Expediente Administrativo</option>
                    <option value="LEY MUNICIPAL" {{ old('documentos.'.$index.'.tipo_documento') == 'LEY MUNICIPAL' ? 'selected' : '' }}>Ley Municipal</option>
                    <option value="MEMORÁNDUM" {{ old('documentos.'.$index.'.tipo_documento') == 'MEMORÁNDUM' ? 'selected' : '' }}>Memorándum</option>
                    <option value="NOTA" {{ old('documentos.'.$index.'.tipo_documento') == 'NOTA' ? 'selected' : '' }}>Nota</option>
                </select>
                @error('documentos.'.$index.'.tipo_documento')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nombre / Descripción -->
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Nombre / Descripción *</label>
                <input type="text" name="documentos[{{ $index }}][nombre_documento]" 
                       class="form-control @error('documentos.'.$index.'.nombre_documento') is-invalid @enderror"
                       placeholder="Ej: DE OBRA Nº 555/25"
                       value="{{ old('documentos.'.$index.'.nombre_documento') }}" required>
                @error('documentos.'.$index.'.nombre_documento')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Número de Documento -->
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Número de Documento *</label>
                <input type="text" name="documentos[{{ $index }}][numero_documento]" 
                       class="form-control @error('documentos.'.$index.'.numero_documento') is-invalid @enderror"
                       placeholder="Ej: 555/25"
                       value="{{ old('documentos.'.$index.'.numero_documento') }}" required>
                @error('documentos.'.$index.'.numero_documento')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Código Adicional -->
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Código Adicional <small class="text-muted">(Opcional)</small></label>
                <input type="text" name="documentos[{{ $index }}][codigo_adicional]" 
                       class="form-control"
                       placeholder="Ej: ANPE/SADM-8/O/065/25"
                       value="{{ old('documentos.'.$index.'.codigo_adicional') }}">
            </div>

            <!-- Cantidad Ejemplares -->
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Cant. Ejemplares *</label>
                <input type="number" name="documentos[{{ $index }}][cantidad_ejemplares]" 
                       class="form-control @error('documentos.'.$index.'.cantidad_ejemplares') is-invalid @enderror"
                       min="1" value="{{ old('documentos.'.$index.'.cantidad_ejemplares', 1) }}" required>
                @error('documentos.'.$index.'.cantidad_ejemplares')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tipo de Copia -->
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Tipo de Copia *</label>
                <select name="documentos[{{ $index }}][tipo_copia]" 
                        class="form-select @error('documentos.'.$index.'.tipo_copia') is-invalid @enderror" required>
                    <option value="Fotostática legalizada" {{ old('documentos.'.$index.'.tipo_copia', 'Fotostática legalizada') == 'Fotostática legalizada' ? 'selected' : '' }}>Fotostática Legalizada</option>
                    <option value="Copia simple" {{ old('documentos.'.$index.'.tipo_copia') == 'Copia simple' ? 'selected' : '' }}>Copia Simple</option>
                </select>
                @error('documentos.'.$index.'.tipo_copia')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>