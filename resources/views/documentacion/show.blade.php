@extends('layouts.app-moderno')

@section('title', $documentacion->titulo)

@section('css')
<style>
:root {
    --hc-p50:#eef2ff;--hc-p100:#e0e7ff;--hc-p200:#c7d2fe;
    --hc-p600:#4f46e5;--hc-p700:#4338ca;--hc-v600:#7c3aed;
    --hc-c50:#ecfdf5;--hc-c100:#d1fae5;--hc-c600:#059669;
    --hc-r50:#fef2f2;--hc-r600:#dc2626;
    --hc-b50:#eff6ff;--hc-b600:#2563eb;
    --hc-a50:#fff7ed;--hc-a600:#ea580c;
    --hc-ink:#0f172a;--hc-ink2:#1e293b;--hc-ink3:#334155;
    --hc-ink4:#475569;--hc-ink5:#64748b;
    --hc-surface:#ffffff;--hc-s2:#f8fafc;--hc-s3:#f1f5f9;
    --hc-border:#e2e8f0;
    --hc-r-md:10px;--hc-r-lg:14px;--hc-r-xl:20px;
    --hc-sh-md:0 4px 14px rgba(0,0,0,.08);
    --hc-sh-lg:0 12px 30px rgba(0,0,0,.12);
}

@keyframes hc-fadeIn{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}

.doc-container{
    max-width:1200px;
    margin:0 auto;
    padding:1.5rem;
    animation:hc-fadeIn .5s ease-out;
}

.doc-breadcrumb{
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:1.5rem;
    font-size:.85rem;
    flex-wrap:wrap;
}
.doc-breadcrumb a{
    color:var(--hc-ink4);
    text-decoration:none;
    padding:4px 10px;
    border-radius:6px;
    transition:all .2s;
}
.doc-breadcrumb a:hover{
    background:var(--hc-p50);
    color:var(--hc-p600);
}
.doc-breadcrumb i{
    color:var(--hc-ink5);
    font-size:.7rem;
}
.doc-breadcrumb .active{
    background:linear-gradient(135deg,var(--hc-p600),var(--hc-v600));
    color:white;
    padding:4px 12px;
    border-radius:6px;
    font-weight:600;
}

.doc-main{
    background:var(--hc-surface);
    border-radius:var(--hc-r-xl);
    padding:2rem;
    box-shadow:var(--hc-sh-md);
    margin-bottom:1.5rem;
}

.doc-header{
    margin-bottom:2rem;
    padding-bottom:1.5rem;
    border-bottom:2px solid var(--hc-s3);
}

.doc-badges{
    display:flex;
    gap:8px;
    margin-bottom:1rem;
    flex-wrap:wrap;
}
.doc-badge{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:6px 12px;
    border-radius:100px;
    font-size:.7rem;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.05em;
}
.doc-badge.video{background:var(--hc-r50);color:var(--hc-r600);}
.doc-badge.manual{background:var(--hc-b50);color:var(--hc-b600);}
.doc-badge.tutorial{background:var(--hc-c50);color:var(--hc-c600);}
.doc-badge.faq{background:var(--hc-a50);color:var(--hc-a600);}
.doc-badge.category{background:var(--hc-s3);color:var(--hc-ink4);}

.doc-title{
    font-size:2rem;
    font-weight:800;
    color:var(--hc-ink);
    margin-bottom:1rem;
    line-height:1.2;
}

.doc-meta{
    display:flex;
    gap:1.5rem;
    color:var(--hc-ink5);
    font-size:.85rem;
    flex-wrap:wrap;
}
.doc-meta span{
    display:inline-flex;
    align-items:center;
    gap:6px;
}
.doc-meta i{color:var(--hc-p600);}

.doc-actions{
    display:flex;
    gap:10px;
    margin:1.5rem 0;
    flex-wrap:wrap;
}
.doc-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 16px;
    border-radius:var(--hc-r-md);
    font-size:.85rem;
    font-weight:600;
    text-decoration:none;
    border:none;
    cursor:pointer;
    transition:all .2s;
}
.doc-btn.primary{
    background:linear-gradient(135deg,var(--hc-p600),var(--hc-v600));
    color:white;
    box-shadow:0 4px 12px rgba(79,70,229,.3);
}
.doc-btn.primary:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 16px rgba(79,70,229,.4);
    color:white;
}
.doc-btn.secondary{
    background:var(--hc-surface);
    color:var(--hc-ink3);
    border:1px solid var(--hc-border);
}
.doc-btn.secondary:hover{
    background:var(--hc-s2);
    border-color:var(--hc-p200);
    color:var(--hc-p600);
}

.video-box{
    border-radius:var(--hc-r-xl);
    overflow:hidden;
    margin:1.5rem 0;
    background:#000;
    box-shadow:var(--hc-sh-lg);
}
.video-wrapper{
    position:relative;
    padding-bottom:56.25%;
    height:0;
}
.video-wrapper iframe{
    position:absolute;
    top:0;left:0;
    width:100%;height:100%;
    border:none;
}

.pdf-box{
    border-radius:var(--hc-r-xl);
    overflow:hidden;
    margin:1.5rem 0;
    border:2px solid var(--hc-border);
    box-shadow:var(--hc-sh-md);
}
.pdf-header{
    background:linear-gradient(135deg,#1e293b,#0f172a);
    color:white;
    padding:12px 18px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.pdf-header-left{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:600;
}
.pdf-header-left i{
    font-size:1.25rem;
    color:#f87171;
}
.pdf-header a{
    color:white;
    text-decoration:none;
    padding:6px 12px;
    background:rgba(255,255,255,.1);
    border-radius:6px;
    font-size:.8rem;
    margin-left:8px;
    transition:all .2s;
}
.pdf-header a:hover{
    background:rgba(255,255,255,.2);
}
.pdf-viewer{
    width:100%;
    height:700px;
    border:none;
}

.faq-box{
    background:linear-gradient(135deg,#fffbeb,#fef3c7);
    border:2px solid #fde68a;
    border-radius:var(--hc-r-xl);
    padding:2rem;
    margin:1.5rem 0;
}
.faq-box h4{
    display:flex;
    align-items:center;
    gap:10px;
    color:#92400e;
    font-size:1.1rem;
    margin-bottom:1rem;
}
.faq-box h4 i{
    font-size:1.5rem;
    color:#d97706;
}
.faq-box p{
    color:#78350f;
    line-height:1.7;
    margin:0;
}

.desc-box{
    background:var(--hc-s2);
    border-radius:var(--hc-r-xl);
    padding:1.5rem;
    margin:1.5rem 0;
    border:1px solid var(--hc-border);
}
.desc-box h4{
    display:flex;
    align-items:center;
    gap:10px;
    color:var(--hc-ink);
    margin-bottom:1rem;
}
.desc-box h4 i{color:var(--hc-p600);}
.desc-box p{
    color:var(--hc-ink3);
    line-height:1.7;
    margin:0;
}

.doc-stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:1rem;
    margin-top:2rem;
    padding-top:2rem;
    border-top:2px solid var(--hc-s3);
}
.stat-box{
    background:linear-gradient(135deg,var(--hc-p600),var(--hc-v600));
    color:white;
    padding:1.5rem;
    border-radius:var(--hc-r-lg);
    text-align:center;
    position:relative;
    overflow:hidden;
}
.stat-box::before{
    content:'';
    position:absolute;
    top:-20px;right:-20px;
    width:60px;height:60px;
    background:rgba(255,255,255,.15);
    border-radius:50%;
}
.stat-box:nth-child(2){
    background:linear-gradient(135deg,var(--hc-c600),var(--hc-c500));
}
.stat-box:nth-child(3){
    background:linear-gradient(135deg,var(--hc-b600),var(--hc-b500));
}
.stat-box i{
    font-size:1.75rem;
    margin-bottom:.5rem;
    opacity:.9;
}
.stat-box .num{
    font-size:1.5rem;
    font-weight:800;
    margin-bottom:.25rem;
}
.stat-box .label{
    font-size:.72rem;
    opacity:.85;
    text-transform:uppercase;
    letter-spacing:.05em;
}

.doc-sidebar{
    display:flex;
    flex-direction:column;
    gap:1rem;
}
.side-card{
    background:var(--hc-surface);
    border-radius:var(--hc-r-xl);
    padding:1.25rem;
    box-shadow:var(--hc-sh-md);
}
.side-card h3{
    font-size:.95rem;
    font-weight:700;
    color:var(--hc-ink);
    margin-bottom:1rem;
    display:flex;
    align-items:center;
    gap:8px;
}
.side-card h3 i{
    color:var(--hc-p600);
    font-size:1.1rem;
}

.related-list{
    display:flex;
    flex-direction:column;
    gap:8px;
}
.related-link{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px;
    background:var(--hc-s2);
    border-radius:var(--hc-r-md);
    text-decoration:none;
    color:inherit;
    transition:all .2s;
}
.related-link:hover{
    background:var(--hc-s3);
    transform:translateX(3px);
}
.related-link i:first-child{
    font-size:1.25rem;
    color:var(--hc-p600);
}
.related-link .info{
    flex:1;
    min-width:0;
}
.related-link .title{
    font-size:.825rem;
    font-weight:600;
    color:var(--hc-ink2);
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}
.related-link .meta{
    font-size:.7rem;
    color:var(--hc-ink5);
}
.related-link i:last-child{
    color:var(--hc-ink6);
    font-size:.8rem;
}

.support-box{
    background:linear-gradient(135deg,var(--hc-p600),var(--hc-v600));
    color:white;
    padding:1.5rem;
    border-radius:var(--hc-r-xl);
    text-align:center;
    position:relative;
    overflow:hidden;
}
.support-box::before{
    content:'🎧';
    position:absolute;
    top:-10px;right:-10px;
    font-size:4rem;
    opacity:.15;
}
.support-box h3{
    font-size:1.1rem;
    margin-bottom:.5rem;
}
.support-box p{
    font-size:.85rem;
    opacity:.9;
    margin-bottom:1rem;
}
.support-box a{
    display:block;
    padding:10px;
    background:white;
    color:var(--hc-p700);
    text-decoration:none;
    border-radius:var(--hc-r-md);
    font-weight:700;
    font-size:.85rem;
    margin-bottom:8px;
    transition:all .2s;
}
.support-box a:hover{
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(0,0,0,.2);
}
.support-box a:last-child{
    background:rgba(255,255,255,.15);
    color:white;
    margin-bottom:0;
}

@media (max-width:992px){
    .doc-stats{grid-template-columns:1fr;}
}
@media (max-width:768px){
    .doc-container{padding:1rem;}
    .doc-main{padding:1.5rem;}
    .doc-title{font-size:1.5rem;}
    .pdf-viewer{height:500px;}
    .doc-actions{flex-direction:column;}
    .doc-btn{width:100%;justify-content:center;}
}
</style>
@endsection

@section('contenido')
<div class="doc-container">

    <nav class="doc-breadcrumb">
        <a href="{{ route('dashboard') }}">
            <i class="bi bi-house-door-fill"></i> Inicio
        </a>
        <i class="bi bi-chevron-right"></i>
        <a href="{{ route('documentacion.index') }}">
            <i class="bi bi-question-circle-fill"></i> Centro de Ayuda
        </a>
        <i class="bi bi-chevron-right"></i>
        <span class="active">{{ Str::limit($documentacion->titulo, 30) }}</span>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="doc-main">
                
                <div class="doc-header">
                    <div class="doc-badges">
                        <span class="doc-badge {{ $documentacion->tipo }}">
                            @switch($documentacion->tipo)
                                @case('video')<i class="bi bi-play-circle-fill"></i>@break
                                @case('manual')<i class="bi bi-file-earmark-pdf-fill"></i>@break
                                @case('tutorial')<i class="bi bi-journal-bookmark-fill"></i>@break
                                @case('faq')<i class="bi bi-question-circle-fill"></i>@break
                            @endswitch
                            {{ $documentacion->tipo_label }}
                        </span>
                        <span class="doc-badge category">
                            <i class="bi bi-folder-fill"></i> {{ $documentacion->categoria_label }}
                        </span>
                    </div>

                    <h1 class="doc-title">{{ $documentacion->titulo }}</h1>

                    <div class="doc-meta">
                        <span><i class="bi bi-eye-fill"></i> {{ number_format($documentacion->vistas) }} visualizaciones</span>
                        <span><i class="bi bi-calendar-event"></i> {{ $documentacion->created_at->format('d/m/Y') }}</span>
                        <span><i class="bi bi-clock-history"></i> {{ $documentacion->updated_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="doc-actions">
                    @if($documentacion->archivo_path)
                        <a href="{{ Storage::url($documentacion->archivo_path) }}" class="doc-btn primary" download>
                            <i class="bi bi-download"></i> Descargar PDF
                        </a>
                        <a href="{{ Storage::url($documentacion->archivo_path) }}" target="_blank" class="doc-btn secondary">
                            <i class="bi bi-arrows-fullscreen"></i> Pantalla Completa
                        </a>
                    @endif
                    <button onclick="window.print()" class="doc-btn secondary">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                    <button onclick="hcShare()" class="doc-btn secondary">
                        <i class="bi bi-share"></i> Compartir
                    </button>
                </div>

                @if($documentacion->tipo === 'video' && $documentacion->video_url)
                    <div class="video-box">
                        <div class="video-wrapper">
                            <iframe src="{{ $documentacion->video_url_completa }}" allowfullscreen></iframe>
                        </div>
                    </div>
                @endif

                @if($documentacion->archivo_path)
                    <div class="pdf-box">
                        <div class="pdf-header">
                            <div class="pdf-header-left">
                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                <span>Documento PDF</span>
                            </div>
                            <div>
                                <a href="{{ Storage::url($documentacion->archivo_path) }}" target="_blank">
                                    <i class="bi bi-arrows-fullscreen"></i> Ampliar
                                </a>
                                <a href="{{ Storage::url($documentacion->archivo_path) }}" download>
                                    <i class="bi bi-download"></i> Descargar
                                </a>
                            </div>
                        </div>
                        <iframe src="{{ Storage::url($documentacion->archivo_path) }}" class="pdf-viewer"></iframe>
                    </div>
                @endif

                @if($documentacion->tipo === 'faq' && !$documentacion->archivo_path)
                    <div class="faq-box">
                        <h4><i class="bi bi-lightbulb-fill"></i> Respuesta</h4>
                        <p>{{ $documentacion->descripcion ?? 'Contenido no disponible.' }}</p>
                    </div>
                @endif

                @if($documentacion->descripcion && $documentacion->tipo !== 'faq')
                    <div class="desc-box">
                        <h4><i class="bi bi-info-circle-fill"></i> Descripción</h4>
                        <p>{{ $documentacion->descripcion }}</p>
                    </div>
                @endif

                <div class="doc-stats">
                    <div class="stat-box">
                        <i class="bi bi-eye-fill"></i>
                        <div class="num">{{ number_format($documentacion->vistas) }}</div>
                        <div class="label">Visualizaciones</div>
                    </div>
                    <div class="stat-box">
                        <i class="bi bi-calendar-check-fill"></i>
                        <div class="num">{{ $documentacion->created_at->format('d/m/Y') }}</div>
                        <div class="label">Publicado</div>
                    </div>
                    <div class="stat-box">
                        <i class="bi bi-clock-fill"></i>
                        <div class="num">{{ $documentacion->updated_at->diffForHumans() }}</div>
                        <div class="label">Actualizado</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="doc-sidebar">
                
                <div class="side-card">
                    <h3><i class="bi bi-bookmark-star-fill"></i> Documentos Relacionados</h3>
                    @if($relacionados->count() > 0)
                        <div class="related-list">
                            @foreach($relacionados as $rel)
                                <a href="{{ route('documentacion.show', $rel) }}" class="related-link">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <div class="info">
                                        <div class="title">{{ Str::limit($rel->titulo, 45) }}</div>
                                        <div class="meta">
                                            <i class="bi bi-eye-fill"></i> {{ number_format($rel->vistas) }}
                                        </div>
                                    </div>
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p style="color:var(--hc-ink5);text-align:center;font-size:.85rem;padding:1rem;">
                            No hay documentos relacionados
                        </p>
                    @endif
                </div>

                <div class="support-box">
                    <h3>¿Necesitas más ayuda?</h3>
                    <p>Contáctanos y te asistiremos</p>
                    <a href="mailto:soporte@gamea.bo">
                        <i class="bi bi-envelope-fill"></i> Enviar Email
                    </a>
                    <a href="https://wa.me/591XXXXXXXX">
                        <i class="bi bi-whatsapp"></i> WhatsApp
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function hcShare(){
    if(navigator.share){
        navigator.share({
            title:'{{ addslashes($documentacion->titulo) }}',
            text:'Mira este documento del Centro de Ayuda',
            url:window.location.href
        }).catch(function(){});
    } else {
        navigator.clipboard.writeText(window.location.href).then(function(){
            alert('Enlace copiado al portapapeles');
        }).catch(function(){
            alert('No se pudo copiar el enlace');
        });
    }
}
</script>
@endsection