<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="{{ route('inspecciones.index') }}" class="bg-white shadow rounded-lg p-6 hover:shadow-md transition flex items-start gap-4">
                    <div class="bg-indigo-100 text-indigo-600 rounded-lg p-3 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Inspecciones</h3>
                        <p class="text-sm text-gray-500 mt-1">Registra y consulta las inspecciones de calidad realizadas.</p>
                    </div>
                </a>

                <a href="{{ route('incidencias.index') }}" class="bg-white shadow rounded-lg p-6 hover:shadow-md transition flex items-start gap-4">
                    <div class="bg-amber-100 text-amber-600 rounded-lg p-3 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Incidencias</h3>
                        <p class="text-sm text-gray-500 mt-1">Reporta y da seguimiento a incidencias detectadas.</p>
                    </div>
                </a>

                @hasanyrole('tecnico|administrador')
                    <a href="{{ route('reportes.index') }}" class="bg-white shadow rounded-lg p-6 hover:shadow-md transition flex items-start gap-4">
                        <div class="bg-green-100 text-green-600 rounded-lg p-3 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Reportes</h3>
                            <p class="text-sm text-gray-500 mt-1">Analiza el % de calidad por nave y por módulo.</p>
                        </div>
                    </a>

                    <a href="{{ route('catalogos.index') }}" class="bg-white shadow rounded-lg p-6 hover:shadow-md transition flex items-start gap-4">
                        <div class="bg-sky-100 text-sky-600 rounded-lg p-3 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Catálogos</h3>
                            <p class="text-sm text-gray-500 mt-1">Administra zonas, módulos y puntos de checklist.</p>
                        </div>
                    </a>
                @endhasanyrole

                @role('tecnico')
                    <a href="{{ route('usuarios.index') }}" class="bg-white shadow rounded-lg p-6 hover:shadow-md transition flex items-start gap-4">
                        <div class="bg-purple-100 text-purple-600 rounded-lg p-3 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6 0a4 4 0 10-4-4" /></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Usuarios</h3>
                            <p class="text-sm text-gray-500 mt-1">Gestiona usuarios y roles del sistema.</p>
                        </div>
                    </a>
                @endrole
            </div>
        </div>
    </div>
</x-app-layout>
