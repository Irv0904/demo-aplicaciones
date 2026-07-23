<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; border: 1px solid #000; }
        td { border: 1px solid #000; padding: 5px 8px; }
        .header-blue { background-color: #317CC1; color: #fff; font-weight: bold; }
        .label { font-weight: bold; }
        p { text-align: justify; }
        .firma-box { width: 45%; display: inline-block; text-align: center; padding-top: 20px; }
        .firma-img { max-height: 90px; border-bottom: 1px solid #333; }
    </style>
</head>
<body>

    <table>
        <tr>
            <td class="header-blue" style="width: 25%;">INFORME</td>
            <td class="header-blue" style="width: 55%; text-align: center;">ADMINISTRACIÓN DE MERCA PANAMÁ</td>
            <td class="header-blue" style="width: 10%;">CÓDIGO</td>
            <td class="header-blue" style="width: 10%; text-align: center;">{{ $reporte->codigo }}</td>
        </tr>
        <tr>
            <td class="label" style="text-align: center;">NOMBRE DEL INFORME</td>
            <td colspan="1">GERENCIA ADMINISTRATIVA DE MERCADOS NACIONALES DE LA CADENA DE FRIO, S.A.</td>
            <td class="label">VERSIÓN</td>
            <td style="text-align: center;">{{ $reporte->version }}</td>
        </tr>
        <tr>
            <td class="label">FECHA EMISIÓN</td>
            <td>{{ $reporte->fecha_emision->locale('es')->translatedFormat('d \\d\\e F \\d\\e Y') }}</td>
            <td class="label">REALIZADO POR</td>
            <td>{{ $reporte->realizado_por }}</td>
        </tr>
        <tr>
            <td class="label">DISCUTIDO CON</td>
            <td>{{ $reporte->discutido_con }}</td>
            <td class="label">VALIDADO POR</td>
            <td>{{ $reporte->validado_por }}</td>
        </tr>
        @if ($reporte->reporteRelacionado)
            <tr>
                <td class="label">REPORTE RELACIONADO</td>
                <td colspan="3">{{ $reporte->reporteRelacionado->codigo }}</td>
            </tr>
        @endif
    </table>

    <p style="margin-top: 16px;"><strong>ACONTECIMIENTO:</strong></p>
    <p>{{ $reporte->acontecimiento }}</p>

    @if ($reporte->articulos_infringidos)
        <p>{{ $reporte->articulos_infringidos }}</p>
    @endif

    <table style="border: none; margin-top: 40px;">
        <tr>
            <td style="border: none; text-align: center; width: 33%;">
                <img class="firma-img" src="{{ $reporte->firma_realizado_base64 }}"><br>
                {{ $reporte->realizado_por }}<br>
                <small>Realizado por</small>
            </td>
            <td style="border: none; text-align: center; width: 33%;">
                <img class="firma-img" src="{{ $reporte->firma_discutido_base64 }}"><br>
                {{ $reporte->discutido_con }}<br>
                <small>Discutido con</small>
            </td>
            <td style="border: none; text-align: center; width: 33%;">
                <img class="firma-img" src="{{ $reporte->firma_validado_base64 }}"><br>
                {{ $reporte->validado_por }}<br>
                <small>Validado por</small>
            </td>
        </tr>
    </table>

</body>
</html>
