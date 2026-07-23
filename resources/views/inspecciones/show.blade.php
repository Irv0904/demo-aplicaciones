<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $inspeccion->tipoLabel() }} — {{ $inspeccion->fecha->format('d/m/Y') }}
            </h2>
            <a href="{{ route('inspecciones.pdf', $inspeccion) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">
                Descargar PDF
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-6">

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-md p-3">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold text-gray-700 mb-2">Datos generales</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                <div><dt class="text-gray-500">Zona</dt><dd>{{ $inspeccion->zona?->nombre ?? $inspeccion->zona_texto ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">Módulo</dt><dd>{{ $inspeccion->modulo?->nombre ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">Tipo de visita</dt><dd>{{ \App\Models\Inspeccion::TIPOS_VISITA[$inspeccion->tipo_visita] }}</dd></div>
                <div><dt class="text-gray-500">Arrendatario</dt><dd>{{ $inspeccion->arrendatario ?: '—' }}</dd></div>
                <div><dt class="text-gray-500">Administrador</dt><dd>{{ $inspeccion->administrador ?: '—' }}</dd></div>
                <div><dt class="text-gray-500">Celular / correo</dt><dd>{{ $inspeccion->celular_correo ?: '—' }}</dd></div>
                <div><dt class="text-gray-500">Actividad del local</dt><dd>{{ $inspeccion->actividad_local ?: '—' }}</dd></div>
                <div><dt class="text-gray-500">Supervisor de Calidad</dt><dd>{{ $inspeccion->inspector->name }}</dd></div>
            </dl>
        </div>

        @if ($inspeccion->checklistRespuestas->isNotEmpty())
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-2">Checklist</h3>
                <div class="space-y-1 text-sm">
                    @foreach ($inspeccion->checklistRespuestas as $respuesta)
                        <div class="flex justify-between border-b py-1">
                            <span>{{ $respuesta->checklistItem->descripcion }}</span>
                            <span class="{{ $respuesta->conforme ? 'text-green-600' : 'text-red-600' }} font-medium">
                                {{ $respuesta->conforme ? 'Conforme' : 'No conforme' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($inspeccion->organolepticos->isNotEmpty())
            <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
                <h3 class="font-semibold text-gray-700 mb-2">Propiedades organolépticas</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="pb-2 pr-4">Producto</th>
                            <th class="pb-2">Olor</th>
                            <th class="pb-2">Textura</th>
                            <th class="pb-2">Color</th>
                            <th class="pb-2">Otros — productos sin conformidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inspeccion->organolepticos as $organoleptico)
                            <tr class="border-b last:border-0">
                                <td class="py-2 pr-4">{{ $organoleptico->producto ?: '—' }}</td>
                                <td class="py-2">{{ $organoleptico->olor_conforme ? 'Conforme' : 'No conforme' }}</td>
                                <td class="py-2">{{ $organoleptico->textura_conforme ? 'Conforme' : 'No conforme' }}</td>
                                <td class="py-2">{{ $organoleptico->color_conforme ? 'Conforme' : 'No conforme' }}</td>
                                <td class="py-2">{{ $organoleptico->no_conformidad ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($inspeccion->productosImportados->isNotEmpty())
            <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
                <h3 class="font-semibold text-gray-700 mb-2">Productos importados</h3>
                <table class="text-sm w-full">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th>Ítem</th><th>Empresa</th><th>País</th><th>Cosecha</th><th>Empaque</th><th>Vencimiento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inspeccion->productosImportados as $producto)
                            <tr class="border-t">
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
            </div>
        @endif

        @if ($inspeccion->empleados->isNotEmpty())
            <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
                <h3 class="font-semibold text-gray-700 mb-2">Empleados</h3>
                <table class="text-sm w-full">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th>Nombre</th><th>Cédula</th><th>Carnet verde</th><th>Venc. verde</th><th>Carnet blanco</th><th>Venc. blanco</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inspeccion->empleados as $empleado)
                            <tr class="border-t">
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
            </div>
        @endif

        @if ($inspeccion->observaciones)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-2">Observaciones</h3>
                <p class="text-sm">{{ $inspeccion->observaciones }}</p>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="text-center">
                <img src="{{ $inspeccion->firma_arrendatario_base64 }}" class="mx-auto border rounded-md" style="max-height: 120px;">
                <p class="text-sm mt-1 font-medium">{{ $inspeccion->firma_arrendatario_nombre }}</p>
                <p class="text-xs text-gray-500">Arrendatario / Administrador</p>
            </div>
            <div class="text-center">
                <img src="{{ $inspeccion->firma_representante_base64 }}" class="mx-auto border rounded-md" style="max-height: 120px;">
                <p class="text-sm mt-1 font-medium">{{ $inspeccion->firma_representante_nombre }}</p>
                <p class="text-xs text-gray-500">Supervisor de Calidad</p>
            </div>
        </div>
    </div>
</x-app-layout>
