<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reportes de calidad
        </h2>
    </x-slot>

    @php
        $colorPorcentaje = function (?float $p) {
            if ($p === null) return 'bg-gray-100 text-gray-500';
            if ($p >= 90) return 'bg-green-100 text-green-800';
            if ($p >= 70) return 'bg-yellow-100 text-yellow-800';
            return 'bg-red-100 text-red-800';
        };
        $barraPorcentaje = function (?float $p) {
            if ($p === null) return 'bg-gray-300';
            if ($p >= 90) return 'bg-green-500';
            if ($p >= 70) return 'bg-yellow-500';
            return 'bg-red-500';
        };
    @endphp

    <div class="max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold text-gray-700 mb-3">Filtrar por fecha</h3>
            <form method="GET" class="grid grid-cols-2 sm:grid-cols-4 gap-3 items-end">
                <div>
                    <label class="block text-xs text-gray-500">Desde</label>
                    <input type="date" name="desde" value="{{ request('desde') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Hasta</label>
                    <input type="date" name="hasta" value="{{ request('hasta') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>
                <div>
                    <button class="bg-gray-700 text-white px-4 py-2 rounded-md text-sm w-full">Filtrar</button>
                </div>
                <div>
                    <a href="{{ route('reportes.index') }}" class="block text-center text-sm text-indigo-600 underline px-4 py-2">Limpiar</a>
                </div>
            </form>
            <p class="text-xs text-gray-400 mt-2">
                Cálculo: cada punto del checklist "Conforme" vale 1, cada "No conforme" vale 0. El porcentaje de calidad es el promedio de todos los puntos evaluados.
            </p>
        </div>

        {{-- ================= POR NAVE (ZONA) ================= --}}
        @foreach ($zonas as $reporteZona)
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-semibold text-gray-800 text-lg">{{ $reporteZona->zona->nombre }}</h3>
                        <p class="text-xs text-gray-400">{{ $reporteZona->total_inspecciones }} inspección(es) registradas</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $colorPorcentaje($reporteZona->porcentaje) }}">
                        {{ $reporteZona->porcentaje !== null ? $reporteZona->porcentaje.'%' : 'Sin datos' }}
                    </span>
                </div>

                @if ($reporteZona->modulos->isEmpty())
                    <p class="text-sm text-gray-400">Esta nave no tiene módulos registrados en el catálogo.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="pb-2">Módulo</th>
                                    <th class="pb-2">Inspecciones</th>
                                    <th class="pb-2">Puntos conformes</th>
                                    <th class="pb-2">Calidad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reporteZona->modulos as $reporteModulo)
                                    <tr class="border-b">
                                        <td class="py-2">{{ $reporteModulo->modulo->nombre }}</td>
                                        <td class="py-2">{{ $reporteModulo->total_inspecciones }}</td>
                                        <td class="py-2">
                                            @if ($reporteModulo->total_puntos > 0)
                                                {{ $reporteModulo->puntos_conformes }} / {{ $reporteModulo->total_puntos }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="py-2">
                                            <div class="flex items-center gap-2">
                                                <div class="w-32 bg-gray-100 rounded-full h-2">
                                                    <div class="h-2 rounded-full {{ $barraPorcentaje($reporteModulo->porcentaje) }}"
                                                         style="width: {{ $reporteModulo->porcentaje ?? 0 }}%"></div>
                                                </div>
                                                <span class="text-xs font-medium {{ $reporteModulo->porcentaje === null ? 'text-gray-400' : '' }}">
                                                    {{ $reporteModulo->porcentaje !== null ? $reporteModulo->porcentaje.'%' : 'Sin datos' }}
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endforeach

        {{-- ================= ÁREAS ABIERTAS (SIN NAVE/MÓDULO) ================= --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold text-gray-800 text-lg mb-4">Áreas Abiertas</h3>

            @if ($areasAbiertas->isEmpty())
                <p class="text-sm text-gray-400">No hay inspecciones de áreas abiertas registradas todavía.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="pb-2">Área</th>
                                <th class="pb-2">Inspecciones</th>
                                <th class="pb-2">Calidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($areasAbiertas as $area)
                                <tr class="border-b">
                                    <td class="py-2">{{ $area->nombre }}</td>
                                    <td class="py-2">{{ $area->total_inspecciones }}</td>
                                    <td class="py-2">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $colorPorcentaje($area->porcentaje) }}">
                                            {{ $area->porcentaje !== null ? $area->porcentaje.'%' : 'Sin datos' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
