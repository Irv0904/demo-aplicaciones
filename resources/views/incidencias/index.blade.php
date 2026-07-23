<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reportes de incidencia
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-6">

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-md p-3">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('incidencias.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">
                + Nuevo reporte de incidencia
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-2">Código</th>
                        <th class="pb-2">Fecha</th>
                        <th class="pb-2">Registrado por</th>
                        <th class="pb-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reportes as $reporte)
                        <tr class="border-b">
                            <td class="py-2 font-medium">{{ $reporte->codigo }}</td>
                            <td class="py-2">{{ $reporte->fecha_emision->format('d/m/Y') }}</td>
                            <td class="py-2">{{ $reporte->creador->name }}</td>
                            <td class="py-2 text-right">
                                <a href="{{ route('incidencias.show', $reporte) }}" class="text-indigo-600 underline">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-gray-400">Sin reportes de incidencia todavía.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $reportes->links() }}
        </div>
    </div>
</x-app-layout>
