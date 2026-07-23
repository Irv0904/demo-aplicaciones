<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Inspecciones
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-6">

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-md p-3">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold text-gray-700 mb-3">Nueva inspección de rutina</h3>
            <div class="grid grid-cols-1 sm:grid-cols-5 gap-2">
                @foreach (\App\Models\Inspeccion::TIPOS as $valor => $etiqueta)
                    <a href="{{ route('inspecciones.create', $valor) }}"
                       class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-md text-sm text-center">
                        {{ $etiqueta }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold text-gray-700 mb-3">Filtros</h3>
            <form method="GET" class="grid grid-cols-2 sm:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-xs text-gray-500">Zona</label>
                    <select name="zona_id" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Todas</option>
                        @foreach ($zonas as $zona)
                            <option value="{{ $zona->id }}" @selected(request('zona_id') == $zona->id)>{{ $zona->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Tipo</label>
                    <select name="tipo" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Todos</option>
                        @foreach (\App\Models\Inspeccion::TIPOS as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(request('tipo') == $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                </div>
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
            </form>
        </div>

        <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
            <h3 class="font-semibold text-gray-700 mb-3">Historial</h3>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-2">Fecha</th>
                        <th class="pb-2">Tipo</th>
                        <th class="pb-2">Zona / Módulo</th>
                        <th class="pb-2">Inspector</th>
                        <th class="pb-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inspecciones as $inspeccion)
                        <tr class="border-b">
                            <td class="py-2">{{ $inspeccion->fecha->format('d/m/Y') }}</td>
                            <td class="py-2">{{ $inspeccion->tipoLabel() }}</td>
                            <td class="py-2">{{ $inspeccion->zona?->nombre ?? $inspeccion->zona_texto ?? '—' }} / {{ $inspeccion->modulo?->nombre ?? '—' }}</td>
                            <td class="py-2">{{ $inspeccion->inspector->name }}</td>
                            <td class="py-2 text-right">
                                <a href="{{ route('inspecciones.show', $inspeccion) }}" class="text-indigo-600 underline">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-gray-400">Sin inspecciones registradas todavía.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $inspecciones->links() }}
        </div>
    </div>
</x-app-layout>
