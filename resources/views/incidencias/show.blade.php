<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Reporte de incidencia {{ $reporte->codigo }}
            </h2>
            <a href="{{ route('incidencias.pdf', $reporte) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">
                Descargar PDF
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-6">

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-md p-3">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                <div><dt class="text-gray-500">Código</dt><dd class="font-medium">{{ $reporte->codigo }}</dd></div>
                <div><dt class="text-gray-500">Versión</dt><dd>{{ $reporte->version }}</dd></div>
                <div><dt class="text-gray-500">Fecha de emisión</dt><dd>{{ $reporte->fecha_emision->format('d/m/Y') }}</dd></div>
                <div><dt class="text-gray-500">Registrado por</dt><dd>{{ $reporte->creador->name }}</dd></div>
                @if ($reporte->reporteRelacionado)
                    <div><dt class="text-gray-500">Reporte relacionado</dt>
                        <dd><a href="{{ route('incidencias.show', $reporte->reporteRelacionado) }}" class="text-indigo-600 underline">{{ $reporte->reporteRelacionado->codigo }}</a></dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold text-gray-700 mb-2">Acontecimiento</h3>
            <p class="text-sm whitespace-pre-line">{{ $reporte->acontecimiento }}</p>
        </div>

        @if ($reporte->articulos_infringidos)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-2">Artículos infringidos</h3>
                <p class="text-sm whitespace-pre-line">{{ $reporte->articulos_infringidos }}</p>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="text-center">
                <img src="{{ $reporte->firma_realizado_base64 }}" class="mx-auto border rounded-md" style="max-height: 100px;">
                <p class="text-sm mt-1 font-medium">{{ $reporte->realizado_por }}</p>
                <p class="text-xs text-gray-500">Realizado por</p>
            </div>
            <div class="text-center">
                <img src="{{ $reporte->firma_discutido_base64 }}" class="mx-auto border rounded-md" style="max-height: 100px;">
                <p class="text-sm mt-1 font-medium">{{ $reporte->discutido_con }}</p>
                <p class="text-xs text-gray-500">Discutido con</p>
            </div>
            <div class="text-center">
                <img src="{{ $reporte->firma_validado_base64 }}" class="mx-auto border rounded-md" style="max-height: 100px;">
                <p class="text-sm mt-1 font-medium">{{ $reporte->validado_por }}</p>
                <p class="text-xs text-gray-500">Validado por</p>
            </div>
        </div>
    </div>
</x-app-layout>
