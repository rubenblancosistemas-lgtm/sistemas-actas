<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $tramite->numero_cite }} - {{ config('app.name') }}</title>

    <style>
        /* ============================================
           CONFIGURACIÓN DE PÁGINA
           ============================================ */
        @page {
            size: A4 portrait;
            margin: 0;
        }

        /* ============================================
           RESET Y BASE
           ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            width: 210mm;
            height: 297mm;
        }

        body {
            width: 210mm;
            min-height: 297mm;
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #000;
            position: relative;
            background: #fff;

            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        /* ============================================
           MEMBRETE REPETIDO EN CADA PÁGINA
           ============================================ */
        .page-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 210mm;
            height: 297mm;
            object-fit: fill;
            z-index: -1;

            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* ============================================
           CONTENEDOR CON MÁRGENES CONTROLADOS
           ============================================ */
        .document-container {
            position: relative;
            z-index: 1;
            width: 210mm;
            /* Espacio para header y footer del membrete */
            padding: 48mm 20mm 38mm 20mm;
            background: transparent;
        }

        /* ============================================
           SECCIONES DEL DOCUMENTO
           ============================================ */
        .document-meta {
            text-align: right;
            margin-bottom: 25px;
            font-size: 10.5pt;
        }

        .document-meta .date {
            margin-bottom: 6px;
        }

        .document-meta .cite {
            font-weight: bold;
        }

        /* Destinatarios */
        .recipients-section {
            margin-bottom: 25px;
        }

        .recipient-row {
            margin-bottom: 15px;
            display: table;
            width: 100%;
            page-break-inside: avoid;
        }

        .recipient-label {
            display: table-cell;
            width: 50px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11pt;
            vertical-align: top;
        }

        .recipient-info {
            display: table-cell;
            vertical-align: top;
            text-transform: uppercase;
            line-height: 1.5;
            font-size: 10pt;
        }

        .recipient-name {
            font-weight: bold;
            margin-bottom: 4px;
        }
        .recipient-position-unit {
            margin-bottom: 4px;
            font-weight: bold;
        }

        /* Referencia */
        .reference-section {
            text-align: right;
            margin: 20px 0;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            font-size: 11pt;
        }

        /* ============================================
           CUERPO DEL DOCUMENTO - CONTROL DE PÁGINAS
           ============================================ */
        .document-body {
            text-align: justify;
            margin: 20px 0;
            font-size: 11pt;
            line-height: 1.6;
            hyphens: auto;
        }

        /* Párrafos con control de viudas y huérfanas */
        .document-body p {
            margin-bottom: 12pt;
            text-indent: 0;
            /* Evita cortes feos */
            orphans: 3;
            widows: 3;
            page-break-inside: auto;
        }

        .document-body p.first-paragraph {
            text-indent: 0;
            margin-bottom: 15pt;
        }

        .document-body p.indent {
            text-indent: 5mm;
            margin-bottom: 12pt;
        }

        .document-body strong {
            font-weight: bold;
        }

        /* Listas con control */
        .document-body ul,
        .document-body ol {
            margin: 12pt 0;
            padding-left: 8mm;
            page-break-inside: auto;
        }

        .document-body li {
            margin-bottom: 8pt;
            line-height: 1.6;
            orphans: 2;
            widows: 2;
        }

        .documentos-list {
            margin-left: 15pt;
        }

        .documentos-list ol {
            margin: 0;
            padding-left: 0;
            list-style-position: inside;
        }

        .documentos-list li {
            margin-bottom: 6pt;
            padding-left: 5px;
        }

        /* Tablas */
        .document-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 15pt 0;
            font-size: 10pt;
            page-break-inside: auto;
        }

        .document-body table thead {
            display: table-header-group;
        }

        .document-body table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .document-body table th,
        .document-body table td {
            border: 1px solid #000;
            padding: 6pt 8pt;
            text-align: left;
            vertical-align: top;
        }

        .document-body table th {
            font-weight: bold;
            background-color: #f0f0f0;
        }

        /* ============================================
           FIRMA - SOLO ÚLTIMA PÁGINA
           ============================================ */
        .signature-section {
            margin-top: 60pt;
            text-align: center;
            page-break-inside: avoid;
        }

        .signature-block {
            display: inline-block;
            text-align: center;
            min-width: 60mm;
        }

        .signature-line {
            width: 65mm;
            border-top: 1px solid #000;
            margin: 0 auto 8pt;
            padding-top: 6pt;
        }

        .signature-name {
            font-weight: bold;
            font-size: 11pt;
            margin-bottom: 4pt;
            text-transform: uppercase;
        }

        .signature-cargo {
            font-size: 10pt;
            line-height: 1.4;
        }

        /* ============================================
           BOTÓN IMPRESIÓN
           ============================================ */
        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background: #1e3a8a;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            z-index: 9999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .btn-print:hover {
            background: #153e75;
            transform: translateY(-2px);
        }

        /* ============================================
           MEDIA PRINT - CRÍTICO
           ============================================ */
        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }

            html, body {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .btn-print {
                display: none !important;
            }

            .page-background {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                height: 100% !important;
                z-index: -1 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .document-container {
                width: 210mm !important;
                padding: 48mm 20mm 38mm 20mm !important;
                background: transparent !important;
            }

            /* Control avanzado de saltos */
            .document-body {
                page-break-inside: auto !important;
            }

            .document-body p,
            .document-body li {
                page-break-inside: auto !important;
                orphans: 3;
                widows: 3;
            }

            /* Evitar cortes en elementos críticos */
            .recipient-row,
            .reference-section,
            .signature-section {
                page-break-inside: avoid !important;
            }

            /* Forzar firma al final */
            .signature-section {
                page-break-before: avoid;
                page-break-after: avoid;
            }
        }

        /* ============================================
           MEDIA SCREEN
           ============================================ */
        @media screen {
            html, body {
                margin: 0;
                padding: 0;
                background: #e5e5e5;
            }

            body {
                width: 210mm;
                margin: auto;
                box-shadow: 0 0 30px rgba(0,0,0,0.15);
            }
        }
    </style>
</head>
<body>

    <!-- MEMBRETE DE FONDO -->
    <img 
        src="{{ asset('imagenes/MENBRETE.png') }}" 
        alt="Membrete Oficial" 
        class="page-background"
    >

    <!-- BOTÓN IMPRIMIR -->
    <button class="btn-print" onclick="window.print()">
        🖨️ Imprimir Documento
    </button>

    <!-- CONTENEDOR PRINCIPAL -->
    <div class="document-container">

        <!-- 1. METADATOS -->
        <div class="document-meta">
            <div class="date">
                El Alto, {{ $tramite->fecha_emision->isoFormat('DD [de] MMMM [de] YYYY') }}
            </div>
            <div class="cite">
                <span class="cite-label">CITE:</span> {{ $tramite->numero_cite }}
            </div>
        </div>

        <!-- 2. DESTINATARIOS -->
        <div class="recipients-section">
            <!-- Destinatario Principal -->
            <div class="recipient-row">
                <div class="recipient-label">A:</div>
                <div class="recipient-info">
                    <!-- Nombre -->
                    <div class="recipient-name">{{ strtoupper($tramite->destinatario_nombre) }}</div>
                    
                    <!-- Cargo y Unidad Juntos (AJUSTE REALIZADO) -->
                    <div class="recipient-position-unit">
                        {{ strtoupper($tramite->destinatario_cargo) }} DE {{ strtoupper($tramite->destinatario_unidad) }}
                    </div>
                    
                    <div>GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO</div>
                </div>
            </div>

            <!-- VÍAS Intermedias -->
            @if($tramite->rutas && $tramite->rutas->where('tipo', 'via')->count() > 0)
                @foreach($tramite->rutas->where('tipo', 'via')->sortBy('orden') as $via)
                    <div class="recipient-row">
                        <div class="recipient-label">VÍA:</div>
                        <div class="recipient-info">
                            <!-- Nombre -->
                            <div class="recipient-name">{{ strtoupper($via->nombre_completo) }}</div>
                            
                            <!-- Cargo y Unidad Juntos (AJUSTE REALIZADO) -->
                            <div class="recipient-position-unit">
                                {{ strtoupper($via->cargo) }} DE {{ strtoupper($via->unidad) }}
                            </div>
                            
                            <div>GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO</div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- 3. REFERENCIA -->
        @if($tramite->referencia)
            <div class="reference-section">
                REF.: EN ATENCIÓN A NOTA CON CITE: {{ strtoupper($tramite->referencia) }}
            </div>
        @endif

        <!-- 4. CUERPO DEL DOCUMENTO -->
        <div class="document-body">
            <p class="first-paragraph"><strong>De mi mayor consideración:</strong></p>
            
            {!! $tramite->cuerpo_documento !!}

            @php
                $documentos = is_array($tramite->documentos_solicitados) 
                    ? $tramite->documentos_solicitados 
                    : json_decode($tramite->documentos_solicitados, true) ?? [];
            @endphp

            <!--@if(!empty($documentos))
                <p class="indent"><strong>Se detallan los documentos requeridos:</strong></p>
                <div class="documentos-list">
                    <ol>
                        @foreach($documentos as $documento)
                            <li>{{ trim($documento) }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif-->

            <p class="ident">Sin otro particular, me despido de usted.</p>
            <p class="ident">Atentamente.</p>
        </div>

    </div>

</body>
</html>