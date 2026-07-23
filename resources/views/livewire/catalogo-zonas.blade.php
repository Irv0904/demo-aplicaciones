<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="font-semibold text-gray-700 mb-3">Agregar zona</h3>
        <form wire:submit="agregarZona" class="flex gap-2">
            <input type="text" wire:model="nuevaZona" placeholder="Nombre de la zona" class="flex-1 rounded-md border-gray-300 text-sm">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Agregar</button>
        </form>
        @error('nuevaZona') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="font-semibold text-gray-700 mb-3">Agregar módulo / nave-área</h3>
        <form wire:submit="agregarModulo" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <select wire:model="moduloZonaId" class="rounded-md border-gray-300 text-sm">
                <option value="">-- Zona --</option>
                @foreach ($zonas as $zona)
                    <option value="{{ $zona->id }}">{{ $zona->nombre }}</option>
                @endforeach
            </select>
            <input type="text" wire:model="nuevoModulo" placeholder="Nombre del módulo" class="rounded-md border-gray-300 text-sm">
            <input type="text" wire:model="nuevoModuloArrendatario" placeholder="Arrendatario" class="rounded-md border-gray-300 text-sm">
            <input type="text" wire:model="nuevoModuloAdministrador" placeholder="Administrador" class="rounded-md border-gray-300 text-sm">
            <input type="text" wire:model="nuevoModuloCelularCorreo" placeholder="Celular / correo" class="rounded-md border-gray-300 text-sm">
            <input type="text" wire:model="nuevoModuloActividad" placeholder="Actividad del local" class="rounded-md border-gray-300 text-sm">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm sm:col-span-3">Agregar módulo</button>
        </form>
        @error('moduloZonaId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        @error('nuevoModulo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="bg-white shadow rounded-lg p-6 space-y-4">
        <h3 class="font-semibold text-gray-700">Zonas y módulos</h3>
        @foreach ($zonas as $zona)
            <div class="border-b pb-3">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-medium">{{ $zona->nombre }}</span>
                    <button wire:click="eliminarZona({{ $zona->id }})"
                            wire:confirm="¿Eliminar esta zona y todos sus módulos?"
                            class="text-red-500 text-sm">Eliminar zona</button>
                </div>
                <div class="space-y-2">
                    @foreach ($zona->modulos as $modulo)
                        <div class="bg-gray-50 rounded-md p-3 text-sm">
                            @if ($editandoModuloId === $modulo->id)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <div class="font-medium sm:col-span-2">{{ $modulo->nombre }}</div>
                                    <input type="text" wire:model="editArrendatario" placeholder="Arrendatario" class="rounded-md border-gray-300 text-sm">
                                    <input type="text" wire:model="editAdministrador" placeholder="Administrador" class="rounded-md border-gray-300 text-sm">
                                    <input type="text" wire:model="editCelularCorreo" placeholder="Celular / correo" class="rounded-md border-gray-300 text-sm">
                                    <input type="text" wire:model="editActividad" placeholder="Actividad del local" class="rounded-md border-gray-300 text-sm">
                                    <div class="sm:col-span-2 flex gap-2">
                                        <button wire:click="guardarEdicionModulo" class="bg-indigo-600 text-white px-3 py-1 rounded-md text-sm">Guardar</button>
                                        <button wire:click="cancelarEdicionModulo" class="text-gray-500 text-sm">Cancelar</button>
                                    </div>
                                </div>
                            @else
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="font-medium">{{ $modulo->nombre }}</div>
                                        <div class="text-gray-500 text-xs mt-1">
                                            {{ $modulo->arrendatario ?: 'Sin arrendatario asignado' }}
                                            @if ($modulo->actividad_local) — {{ $modulo->actividad_local }} @endif
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        <button wire:click="editarModulo({{ $modulo->id }})" class="text-indigo-600 text-xs">Editar</button>
                                        <button wire:click="eliminarModulo({{ $modulo->id }})" class="text-red-500 text-xs">Eliminar</button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
