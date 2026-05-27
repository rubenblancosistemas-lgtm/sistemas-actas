<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 10px; margin-bottom: 20px; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
        .badge { background: #f3f4f6; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <strong>Gobierno Autónomo Municipal de El Alto</strong><br>
        <span style="font-size: 14px;">Unidad de Archivo Central</span>
    </div>

    <p>Estimado(a) destinatario,</p>

    <p>{!! nl2br(e($mensaje)) !!}</p>

    <p>Se adjunta el documento oficial correspondiente al <span class="badge">CITE: {{ $tramite->numero_cite }}</span>.</p>

    <p>Para cualquier consulta, puede comunicarse con la Unidad de Archivo Central.</p>

    <p>Atentamente,<br>
    <strong>{{ $remitente }}</strong><br>
    Archivo Central - GAMEA</p>

    <div class="footer">
        Este es un mensaje automático generado por el Sistema de Gestión Documental.<br>
        Avenida Costanera Nro. 5022, El Alto - Bolivia 
    </div>
</body>
</html>
