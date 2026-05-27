<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Entrega - {{ $acta->codigo_interno }}</title>
    <style>
        /* ============================================
           CONFIGURACIÓN TAMAÑO CARTA (LETTER)
           ============================================ */
        @page {
            margin: 2cm 2cm 2cm 2cm; /* ← REDUCIDO de 3.5cm a 2cm el margen inferior */
            size: letter portrait;
            margin-top: 2cm;
            margin-bottom: 2cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #000;
            width: 100%;
            max-width: 215.9mm;
            margin: 0 auto;
            padding: 0;
            box-sizing: border-box;
        }

        /* ============================================
           ENCABEZADO - POSICIÓN FIJA
           ============================================ */
        .header-container {
            position: fixed;
            top: 0cm;
            TOP: -0.8cm;               
            left: 0;
            right: 0;
            text-align: center;
            z-index: 1000;
            width: 100%;
            margin: 0;
            padding: 0;
        }
        
        .header-img, .footer-img {
            width: 100%;
            height: auto;
            display: block;
            max-width: 100%;
            object-fit: contain;
            max-height: 4cm;
        }
        
        /* ============================================
           FOOTER CON IMAGEN - POSICIÓN AJUSTADA
           ============================================ */
        .footer-container {
            position: fixed;
            bottom: 0.3cm; /* ← AJUSTADO: Cambia este valor para bajar más o menos */
            left: 0;
            right: 0;
            text-align: center;
            width: 100%;
        }

        /* ============================================
           SECCIÓN TÍTULO
           ============================================ */
        .title-section {
            text-align: center;
            margin-bottom: 20px;
            margin-top: 100px;
        }
        .title-section h1 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .title-section .code {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 5px;
            text-decoration: underline;
        }

        /* ============================================
           CONTENIDO
           ============================================ */
        .content {
            text-align: justify;
            margin-bottom: 25px;
        }
        .content .bold {
            font-weight: bold;
        }

        .content-espaciado 
        {
            text-align: justify;
            margin-bottom: 30px; 
        }
        .content-section {
            text-align: justify;
            margin-bottom: 70px;
        }

        /* ============================================
           LISTA DE DOCUMENTOS
           ============================================ */
        .doc-list {
            margin: 20px 0;
            padding-left: 0;
            list-style: none;
        }
        .doc-item {
            margin-bottom: 10px;
            padding-left: 15px;
        }
        .doc-item strong {
            font-weight: bold;
        }
        .doc-code {
            display: block;
            margin-left: 15px;
            margin-top: 2px;
            font-weight: normal;
        }
        .doc-list{
            margin: 50px 0;
            padding: 0;
            list-style: none;
        }

        /* ============================================
           FIRMAS
           ============================================ */
        .signatures {
            margin-top: 80px;
            width: 100%;
            display: table;
        }
        .sig-box {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            text-align: center;
        }
        .sig-line {
            border-top: 1px solid #000;
            width: 80%;
            margin: 0 auto;
            padding-top: 5px;
        }
        .sig-details {
            text-align: left;
            margin-top: 5px;
        }

        /* ============================================
           NOTAS ADICIONALES
           ============================================ */
        .nota {
            margin-top: 20px;
            font-size: 9pt;
            font-style: italic;
            text-align: justify;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        

        /* ============================================
           MEDIA QUERY PARA IMPRESIÓN
           ============================================ */
        @media print {
            @page {
                margin: 2cm 2cm 2cm 2cm;
                size: letter portrait;
            }
            body {
                margin: 0;
                padding: 0;
                width: 100%;
            }
            .header-container, .footer-container {
                position: fixed;
            }
        }
    </style>
</head>
<body>

    <!-- Encabezado fijo -->
    <div class="header-container">
        <img src="{{ public_path('imagenes/ENCABEJADO_ARIBA.png') }}" class="header-img">
    </div>

    <div class="title-section">
        <h1>ACTA DE ENTREGA</h1>
        <div class="code">{{ $acta->codigo_interno }}</div>
    </div>

    <div class="content-section" style="margin-bottom: 70px;">
        En la ciudad de {{ $acta->ciudad }}, a  horas {{ $acta->hora_entrega }} del día 
        <span class="bold">{{ $acta->dia_entrega }}</span> de 
        <span class="bold">{{ $acta->mes_entrega }}</span> del 
        <span class="bold">{{ $acta->anio_entrega }}</span>, en las instalaciones de la 
        <span class="bold">Unidad de Archivo Central</span>, dependiente de la Dirección de Atención Ciudadana, 
        y en atención a la Hoja de Ruta Nº <span class="bold">{{ $acta->hoja_ruta }}</span> (V.U.), 
        se procede a la entrega de 
        @php
            $totalDocs = $acta->documentos->sum('cantidad_ejemplares');
            $tipoCopiaPrincipal = $acta->documentos->first()->tipo_copia;
        @endphp
        @if($totalDocs == 1)
            {{ strtolower($tipoCopiaPrincipal) }} de la siguiente documentación:
        @else
            {{ strtolower($tipoCopiaPrincipal) }}s de la siguiente documentación:
        @endif
    </div>

    <div class="doc-list">
    @foreach($acta->documentos as $doc)
<div class="doc-item">
    <span class="bold">{{ $doc->orden }}. {{ strtoupper($doc->tipo_documento) }} {{ $doc->nombre_documento }} ({{ $doc->cantidad_ejemplares }} {{ $doc->cantidad_ejemplares == 1 ? 'ejemplar' : 'ejemplares' }})</span>
    
    {{-- DEBUG: Ver si el dato existe --}}
    @if($doc->codigo_adicional)
        <br>
        <span class="doc-code">{{ $doc->codigo_adicional }}</span>
    @else
        <br>
        <small style="color: red;">DEBUG: codigo_adicional está vacío</small>
    @endif
</div>
@endforeach
</div>

    <div class="content-espaciado">
        El/la destinatario/a firma el presente documento como constancia de conformidad.
    </div>

    <div class="signatures">
        <div class="sig-box">
            <div class="sig-line">Entregué conforme</div>
        </div>
        <div class="sig-box">
            <div class="sig-line">Recibí conforme</div>
            <div class="sig-details">
                Nombre: {{ $acta->nombre_destinatario }}<br>
                C.I.: {{ $acta->ci_destinatario }}
            </div>
        </div>
    </div>

    <!-- Footer con IMAGEN -->
    <div class="footer-container">
        <img src="{{ public_path('imagenes/ENCABEZADO_BAJA.png') }}" class="footer-img">
    </div>

</body>
</html>