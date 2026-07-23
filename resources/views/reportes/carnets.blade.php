<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Carnets próximos a vencer
            </h2>
            <a href="{{ route('reportes.index') }}" class="text-sm text-indigo-600 underline">Volver a Reportes</a>
        </div>
    </x-slot>

    @php
        $colorFila = function (int $dias) {
            if ($dias < 0) return 'bg-red-50';
            if ($dias <= 7) return 'bg-amber-50';
            return '';
        };
        $colorTexto = function (int $dias) {
            if ($dias < 0) return 'text-red-700';
            if ($dias <= 7) return 'text-amber-700';
            return 'text-gray-700';
        };
    @endphp

    <div class="max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- ================= RESUMEN (BARRAS) POR TIPO DE CARNET (2x2) ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-carnet-resumen-barras titulo="Carnet de manipulador (verde)" :resumen="$resumenVerde" :dias-alerta="$diasAlerta" />
            <x-carnet-resumen-barras titulo="Carnet de salud (blanco)" :resumen="$resumenBlanco" :dias-alerta="$diasAlerta" />
        </div>

        <div class="flex items-start justify-between gap-4">
            <p class="text-sm text-gray-500">
                Empleados con carnet de manipulador (verde) o de salud (blanco) vencido o que vence dentro de los próximos {{ $diasAlerta }} días,
                según lo registrado en las inspecciones.
            </p>
            @if ($carnetsVerde->isNotEmpty() || $carnetsBlanco->isNotEmpty())
                <a href="{{ route('reportes.carnets.exportar') }}" class="shrink-0 inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-md transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" /></svg>
                    Descargar Excel
                </a>
            @endif
        </div>

        {{-- ================= TABLAS POR TIPO DE CARNET (2x2) ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ([['titulo' => 'Carnet de manipulador (verde)', 'lista' => $carnetsVerde], ['titulo' => 'Carnet de salud (blanco)', 'lista' => $carnetsBlanco]] as $grupo)
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">{{ $grupo['titulo'] }}</h3>

                    @if ($grupo['lista']->isEmpty())
                        <p class="text-sm text-gray-400">No hay carnets vencidos ni próximos a vencer.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-500 border-b">
                                        <th class="pb-2">Nombre</th>
                                        <th class="pb-2">Cédula</th>
                                        <th class="pb-2">Nave</th>
                                        <th class="pb-2">Vencimiento</th>
                                        <th class="pb-2">Días restantes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($grupo['lista'] as $carnet)
                                        <tr class="border-b {{ $colorFila($carnet['dias_restantes']) }}">
                                            <td class="py-2">{{ $carnet['nombre'] ?: '—' }}</td>
                                            <td class="py-2">{{ $carnet['cedula'] ?: '—' }}</td>
                                            <td class="py-2">{{ $carnet['nave'] ?: '—' }}</td>
                                            <td class="py-2">{{ $carnet['fecha_vencimiento']->format('d/m/Y') }}</td>
                                            <td class="py-2 font-semibold {{ $colorTexto($carnet['dias_restantes']) }}">
                                                @if ($carnet['dias_restantes'] < 0)
                                                    Vencido hace {{ abs($carnet['dias_restantes']) }} día(s)
                                                @elseif ($carnet['dias_restantes'] === 0)
                                                    Vence hoy
                                                @else
                                                    {{ $carnet['dias_restantes'] }} día(s)
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
