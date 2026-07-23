<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #222; }
        table { width: 100%; border-collapse: collapse; }
        .header-table td { padding: 4px 8px; }
        .header-blue { background-color: #317CC1; color: #fff; font-weight: bold; }
        .section-title { background-color: #eee; font-weight: bold; padding: 4px 6px; margin-top: 10px; }
        .datos-table td { border: 1px solid #ccc; padding: 4px 6px; }
        .checklist-table td, .checklist-table th { border: 1px solid #ccc; padding: 3px 6px; font-size: 10px; }
        .checklist-table th { background-color: #f3f3f3; text-align: left; }
        .firma-box { width: 48%; display: inline-block; text-align: center; vertical-align: top; padding-top: 10px; }
        .firma-img { max-height: 90px; border-bottom: 1px solid #333; }
        h2 { font-size: 14px; margin: 4px 0; }
        h3 { font-size: 12px; margin: 10px 0 4px; }
        p { margin: 4px 0; }
    </style>
</head>
<body>

    <table class="header-table" style="margin-bottom: 10px;">
        <tr>
            <td class="header-blue" style="width: 40%;">MERCADOS NACIONALES DE LA CADENA DE FRÍO, S.A.<br>MERCA PANAMÁ</td>
            <td class="header-blue" style="width: 60%; text-align: center;">DEPARTAMENTO DE ASEGURAMIENTO DE LA CALIDAD<br>{{ strtoupper($inspeccion->tipoLabel()) }}</td>
        </tr>
    </table>

    <table class="datos-table">
        <tr>
            <td><strong>Fecha</strong></td><td>{{ $inspeccion->fecha->format('d/m/Y') }}</td>
            <td><strong>Tipo de inspección</strong></td><td>{{ \App\Models\Inspeccion::TIPOS_VISITA[$inspeccion->tipo_visita] }}</td>
        </tr>
        <tr>
            <td><strong>Zona</strong></td><td>{{ $inspeccion->zona?->nombre ?? $inspeccion->zona_texto ?? '—' }}</td>
            <td><strong>Módulo / Nave-Área</strong></td><td>{{ $inspeccion->modulo?->nombre ?? '—' }}</td>
        </tr>
        <tr>
            <td><strong>Arrendatario</strong></td><td>{{ $inspeccion->arrendatario ?: '—' }}</td>
            <td><strong>Administrador</strong></td><td>{{ $inspeccion->administrador ?: '—' }}</td>
        </tr>
        <tr>
            <td><strong>Celular / correo</strong></td><td>{{ $inspeccion->celular_correo ?: '—' }}</td>
            <td><strong>Actividad del local</strong></td><td>{{ $inspeccion->actividad_local ?: '—' }}</td>
        </tr>
        <tr>
            <td><strong>Supervisor de calidad</strong></td><td colspan="3">{{ $inspeccion->inspector->name }}</td>
        </tr>
    </table>

    @if ($inspeccion->checklistRespuestas->isNotEmpty())
        @foreach ($inspeccion->checklistRespuestas->groupBy('checklistItem.seccion') as $seccion => $respuestas)
            <div class="section-title">{{ $seccion }}</div>
            <table class="checklist-table">
                <thead>
                    <tr><th style="width: 75%;">Ítem</th><th>Conforme</th></tr>
                </thead>
                <tbody>
                    @foreach ($respuestas as $respuesta)
                        <tr>
                            <td>{{ $respuesta->checklistItem->descripcion }}</td>
                            <td>{{ $respuesta->conforme ? 'Conforme' : 'No conforme' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif

    @if ($inspeccion->tipo === \App\Models\Inspeccion::TIPO_CUARTO_FRIO)
        <div class="section-title">Inspección de cuarto frío</div>
        <table class="datos-table">
            <tr>
                <td><strong>Temperatura</strong></td><td>{{ $inspeccion->cf_temperatura }}°C</td>
                <td><strong>Pallets de plástico</strong></td><td>{{ $inspeccion->cf_pallets_plastico ? 'Sí' : 'No' }}</td>
                <td><strong>Aceptable</strong></td><td>{{ $inspeccion->cf_aceptable ? 'Aceptable' : 'No aceptable' }}</td>
            </tr>
        </table>
    @endif

    @if (!is_null($inspeccion->organoleptico_olor_conforme))
        <div class="section-title">Propiedades organolépticas</div>
        <p><strong>Producto:</strong> {{ $inspeccion->organoleptico_producto ?: '—' }}</p>
        <table class="checklist-table">
            <thead>
                <tr><th>Olor</th><th>Textura</th><th>Color</th><th>Otros — productos sin conformidad</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $inspeccion->organoleptico_olor_conforme ? 'Conforme' : 'No conforme' }}</td>
                    <td>{{ $inspeccion->organoleptico_textura_conforme ? 'Conforme' : 'No conforme' }}</td>
                    <td>{{ $inspeccion->organoleptico_color_conforme ? 'Conforme' : 'No conforme' }}</td>
                    <td>{{ $inspeccion->organoleptico_no_conformidad ?: '—' }}</td>
                </tr>
            </tbody>
        </table>
    @endif

    @if ($inspeccion->productosImportados->isNotEmpty())
        <div class="section-title">Productos importados</div>
        <table class="checklist-table">
            <thead>
                <tr><th>Ítem</th><th>Empresa</th><th>País</th><th>Cosecha</th><th>Empaque</th><th>Vencimiento</th></tr>
            </thead>
            <tbody>
                @foreach ($inspeccion->productosImportados as $producto)
                    <tr>
                        <td>{{ $producto->item }}</td>
                        <td>{{ $producto->empresa }}</td>
                        <td>{{ $producto->pais_procedencia }}</td>
                        <td>{{ $producto->fecha_cosecha?->format('d/m/Y') }}</td>
                        <td>{{ $producto->fecha_empaque?->format('d/m/Y') }}</td>
                        <td>{{ $producto->fecha_vencimiento?->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if ($inspeccion->empleados->isNotEmpty())
        <div class="section-title">Empleados</div>
        <table class="checklist-table">
            <thead>
                <tr><th>Nombre</th><th>Cédula</th><th>Carnet verde</th><th>Venc. verde</th><th>Carnet blanco</th><th>Venc. blanco</th></tr>
            </thead>
            <tbody>
                @foreach ($inspeccion->empleados as $empleado)
                    <tr>
                        <td>{{ $empleado->nombre }}</td>
                        <td>{{ $empleado->cedula }}</td>
                        <td>{{ $empleado->carnet_manipulador_verde ? 'Sí' : 'No' }}</td>
                        <td>{{ $empleado->fecha_vencimiento_carnet_verde?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $empleado->carnet_salud_blanco ? 'Sí' : 'No' }}</td>
                        <td>{{ $empleado->fecha_vencimiento_carnet_blanco?->format('d/m/Y') ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if ($inspeccion->observaciones)
        <div class="section-title">Observaciones</div>
        <p>{{ $inspeccion->observaciones }}</p>
    @endif

    <div class="section-title">Firmas</div>
    <div class="firma-box">
        <img class="firma-img" src="{{ $inspeccion->firma_arrendatario_base64 }}"><br>
        {{ $inspeccion->firma_arrendatario_nombre }}<br>
        <small>Arrendatario / Administrador</small>
    </div>
    <div class="firma-box">
        <img class="firma-img" src="{{ $inspeccion->firma_representante_base64 }}"><br>
        {{ $inspeccion->firma_representante_nombre }}<br>
        <small>Supervisor de Calidad</small>
    </div>

</body>
</html>
