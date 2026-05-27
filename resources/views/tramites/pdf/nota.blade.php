<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $tramite->numero_cite }}</title>
    <style>
        @page {
            margin: 20mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
        }

        /* Imágenes con rutas absolutas para PDF */
        .header-img {
            width: 100%;
            max-height: 100px;
            margin-bottom: 15px;
        }

        .footer-img {
            width: 100%;
            max-height: 50px;
            margin-top: 30px;
            position: fixed;
            bottom: 0;
            left: 0;
        }

        .header-line {
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
        }

        .meta-data { text-align: right; margin-bottom: 25px; font-size: 10pt; }
        .meta-item { margin-bottom: 4px; }

        .recipients { margin-bottom: 25px; }
        .recipient-row { margin-bottom: 12px; display: table; width: 100%; }
        .recipient-label { display: table-cell; font-weight: bold; width: 45px; vertical-align: top; text-transform: uppercase; }
        .recipient-details { display: table-cell; vertical-align: top; line-height: 1.4; text-transform: uppercase; }

        .reference { text-align: center; font-weight: bold; margin: 20px 0; text-decoration: underline; }

        .document-body { text-align: justify; margin-bottom: 30px; }
        .document-body p { margin-bottom: 10pt; }
        .indent { text-indent: 2em; }

        .documentos-list { margin-left: 20pt; margin-bottom: 15pt; }
        .documentos-list li { margin-bottom: 4pt; }

        .signature-block { margin-top: 80pt; text-align: center; page-break-inside: avoid; }
        .signature-line { width: 250pt; border-top: 1px solid #000; margin: 0 auto 5pt; padding-top: 3pt; }
        .signature-name { font-weight: bold; font-size: 10pt; text-transform: uppercase; }
        .signature-title { font-size: 9pt; }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <div style="text-align: center;">
        <img src="{{ public_path('imagenes/ENCABEZADO_ARIBA.png') }}" class="header-img" onerror="this.style.display='none'">
        <div class="header-line"></div>
    </div>

    <!-- Datos -->
    <div class="meta-data">
        <div class="meta-item">El Alto, {{ $tramite->fecha_emision->isoFormat('DD [de] MMMM [de] YYYY') }}</div>
        <div class="meta-item"><strong>CITE: {{ $tramite->numero_cite }}</strong></div>
    </div>

    <!-- Destinatarios -->
    <div class="recipients">
        <div class="recipient-row">
            <div class="recipient-label">A:</div>
            <div class="recipient-details">
                {{ strtoupper($tramite->destinatario_nombre) }}<br>
                {{ strtoupper($tramite->destinatario_cargo) }}<br>
                {{ strtoupper($tramite->destinatario_unidad) }}<br>
                GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO
            </div>
        </div>

        @if($tramite->rutas && $tramite->rutas->where('tipo', 'via')->count() > 0)
            @foreach($tramite->rutas->where('tipo', 'via')->sortBy('orden') as $via)
            <div class="recipient-row">
                <div class="recipient-label">VÍA:</div>
                <div class="recipient-details">
                    {{ strtoupper($via->nombre_completo) }}<br>
                    {{ strtoupper($via->cargo) }}<br>
                    {{ strtoupper($via->unidad) }}<br>
                    GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO
                </div>
            </div>
            @endforeach
        @endif
    </div>

    <!-- Referencia -->
    @if($tramite->referencia)
    <div class="reference">
        REF.: EN ATENCIÓN A NOTA CON CITE: {{ strtoupper($tramite->referencia) }}
    </div>
    @endif

    <!-- Cuerpo -->
    <div class="document-body">
        <p class="indent"><strong>De mi mayor consideración:</strong></p>
        {!! $tramite->cuerpo_documento !!}

        @if($tramite->documentos_solicitados && count(is_array($tramite->documentos_solicitados) ? $tramite->documentos_solicitados : json_decode($tramite->documentos_solicitados, true)) > 0)
            @php
                $docs = is_array($tramite->documentos_solicitados) 
                    ? $tramite->documentos_solicitados 
                    : json_decode($tramite->documentos_solicitados, true);
            @endphp
            <p class="indent"><strong>Se detallan los documentos requeridos:</strong></p>
            <div class="documentos-list">
                <ol>
                    @foreach($docs as $doc)
                        <li>{{ $doc }}</li>
                    @endforeach
                </ol>
            </div>
        @endif

        <p class="indent">Sin otro particular, me despido de usted atentamente.</p>
    </div>

    <!-- Firma -->
    <div class="signature-block">
        <div class="signature-line">
            <div class="signature-name">ADMINISTRADOR DEL SISTEMA</div>
            <div class="signature-title">UNIDAD DE ARCHIVO CENTRAL<br>GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO</div>
        </div>
    </div>

    <!-- Pie de Página -->
    <div class="footer-wrapper" style="position: fixed; bottom: 0; width: 100%;">
        <img src="{{ public_path('imagenes/ENCABEZADO_BAJA.png') }}" class="footer-img" onerror="this.style.display='none'">
    </div>
</body>
</html>