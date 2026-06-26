<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Acta de Entrega - {{ $acta->codigo_interno }}</title>

<style>

    /* ==========================================
       CONFIGURACIÓN DE PÁGINA — Carta
    ========================================== */

    @page {
        size: letter portrait;
        margin: 0;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        width: 215.9mm;
        height: 279.4mm;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11pt;
        line-height: 1.6;
        color: #1a1a1a;
        position: relative;

        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    /* ==========================================
       FONDO MEMBRETE — PÁGINA COMPLETA
    ========================================== */

    .page-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 215.9mm;
        height: 279.4mm;
        z-index: -100;

        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* ==========================================
       CONTENEDOR DE CONTENIDO
       Margen calculado directo (no width+padding)
       para que el texto nunca se desborde del
       área imprimible.
    ========================================== */

    .document-container {
        position: relative;
        z-index: 1;
        margin: 44mm 2.5cm 3cm 2.5cm;
    }

    /* ==========================================
       TÍTULO Y CÓDIGO DEL ACTA
    ========================================== */

    .title-section {
        text-align: center;
        margin-bottom: 30px;
    }

    .title-section h1 {
        font-size: 16pt;
        font-weight: bold;
        color: #000;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-decoration: underline;
        text-underline-offset: 4px;
        margin-bottom: 14px;
    }

    .code {
        font-size: 13pt;
        font-weight: bold;
        color: #000;
        text-decoration: underline;
        text-underline-offset: 3px;
        letter-spacing: 0.3px;
    }

    /* ==========================================
       CONTENIDO INTRODUCTORIO
    ========================================== */

    .content-section {
        text-align: justify;
        margin-bottom: 28px;
        hyphens: auto;
    }

    .bold {
        font-weight: bold;
    }

    /* Campo manual: usado cuando un dato de fecha
       (hora/día/mes/año) no fue cargado todavía y
       el acta debe imprimirse con espacio para
       completar a mano, igual que el documento
       institucional físico. */
    .campo-manual {
        display: inline-block;
        min-width: 70px;
        border-bottom: 1px solid #000;
        height: 1em;
    }

    /* ==========================================
       LISTA DE DOCUMENTOS
       Estilo fiel al acta institucional: viñeta
       simple, sin tarjetas ni fondos de color.
    ========================================== */

    .doc-list {
        margin: 0 0 30px 0;
        padding-left: 22px;
        list-style: none;
    }

    .doc-item {
        position: relative;
        margin-bottom: 16px;
        page-break-inside: avoid;
    }

    .doc-item::before {
        content: '•';
        position: absolute;
        left: -18px;
        font-size: 13pt;
        font-weight: bold;
    }

    .doc-item strong {
        font-size: 11pt;
        line-height: 1.5;
    }

    .doc-code {
        display: block;
        margin-top: 4px;
        font-size: 10pt;
        font-weight: normal;
        color: #333;
    }

    /* ==========================================
       TEXTO DE CIERRE
    ========================================== */

    .content-espaciado {
        text-align: justify;
        margin-bottom: 60px;
    }

    /* ==========================================
       FIRMAS
    ========================================== */

    .signatures {
        width: 100%;
        display: table;
        page-break-inside: avoid;
    }

    .sig-box {
        display: table-cell;
        width: 50%;
        text-align: center;
        vertical-align: top;
        padding: 0 14px;
    }

    .sig-line {
        border-top: 1px solid #000;
        padding-top: 8px;
        font-weight: bold;
        font-size: 11pt;
    }

    .sig-details {
        margin-top: 14px;
        text-align: left;
        font-size: 10.5pt;
        line-height: 2;
    }

    .sig-details .label {
        font-weight: normal;
    }

    /* Línea para completar a mano cuando el dato
       del destinatario no fue cargado en el sistema. */
    .campo-manual-firma {
        display: inline-block;
        width: 65%;
        border-bottom: 1px solid #000;
        height: 1em;
        vertical-align: bottom;
    }

</style>
</head>

<body>

<img src="{{ public_path('imagenes/MENBRETE.png') }}" alt="" class="page-background">

<div class="document-container">

    <div class="title-section">
        <h1>Acta de Entrega</h1>
        <div class="code">{{ $acta->codigo_interno }}</div>
    </div>

    @php
        $totalDocs = $acta->documentos->sum('cantidad_ejemplares');
        $tipoCopiaPrincipal = $acta->documentos->first()->tipo_copia ?? 'documento';
        $tipoCopiaTexto = $totalDocs == 1
            ? strtolower($tipoCopiaPrincipal)
            : strtolower($tipoCopiaPrincipal) . 's';

        // Campos de fecha: si alguno no fue cargado en el sistema,
        // se imprime una línea en blanco para completar a mano,
        // tal como en el formato institucional físico.
        $horaTxt = $acta->hora_entrega ?: null;
        $diaTxt  = $acta->dia_entrega ?: null;
        $mesTxt  = $acta->mes_entrega ?: null;
        $anioTxt = $acta->anio_entrega ?: null;
    @endphp
    <div class="content-section">En la ciudad de {{ $acta->ciudad }}, a horas @if($horaTxt)<span class="bold">{{ $horaTxt }}</span>@else<span class="campo-manual"></span>@endif del día @if($diaTxt)<span class="bold">{{ $diaTxt }}</span>@else<span class="campo-manual"></span>@endif de @if($mesTxt)<span class="bold">{{ $mesTxt }}</span>@else<span class="campo-manual"></span>@endif del @if($anioTxt){{ $anioTxt }}@else<span class="campo-manual"></span>@endif, en las instalaciones de la <span class="bold">Unidad de Archivo Central</span>, dependiente de la Dirección de Atención Ciudadana, y en atención a la Hoja de Ruta Nº <span class="bold">{{ $acta->hoja_ruta }}</span> (V.U.), se procede a la entrega de {{ $tipoCopiaTexto }} de la siguiente documentación:</div>

    <ul class="doc-list">
        @foreach($acta->documentos as $doc)
        <li class="doc-item">
            <strong>{{ strtoupper($doc->tipo_documento) }} {{ $doc->nombre_documento }} ({{ $doc->cantidad_ejemplares }} {{ $doc->cantidad_ejemplares == 1 ? 'ejemplar' : 'ejemplares' }})</strong>
            @if($doc->codigo_adicional)
            <span class="doc-code">{{ $doc->codigo_adicional }}</span>
            @endif
        </li>
        @endforeach
    </ul>

    <div class="content-espaciado">El/la destinatario(a) firma el presente documento como constancia de conformidad y recepción de la documentación descrita anteriormente.</div>

    <div class="signatures">
        <div class="sig-box">
            <div class="sig-line">Entregué conforme</div>
        </div>
        <div class="sig-box">
            <div class="sig-line">Recibí conforme</div>
            <div class="sig-details">
                <span class="label">Nombre:</span>
                @if($acta->nombre_destinatario)
                    {{ $acta->nombre_destinatario }}
                @else
                    <span class="campo-manual-firma"></span>
                @endif
                <br>
                <span class="label">C.I.:</span>
                @if($acta->ci_destinatario)
                    {{ $acta->ci_destinatario }}
                @else
                    <span class="campo-manual-firma"></span>
                @endif
            </div>
        </div>
    </div>

</div>

</body>
</html>