<div>
    <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">
            Nuevo reporte de incidencia
            <span class="text-sm font-normal text-gray-500">— código provisional {{ $this->codigoProvisional }}</span>
        </h2>

        <div class="bg-white shadow rounded-lg p-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha de emisión</label>
                    <input type="date" wire:model="fecha_emision" class="mt-1 block w-full rounded-md border-gray-300">
                    @error('fecha_emision') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Versión</label>
                    <input type="number" min="1" wire:model="version" class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Reporte relacionado (opcional)</label>
                    <select wire:model="reporte_relacionado_id" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">-- Ninguno --</option>
                        @foreach ($this->reportesAnteriores as $anterior)
                            <option value="{{ $anterior->id }}">{{ $anterior->codigo }} — {{ $anterior->fecha_emision->format('d/m/Y') }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Acontecimiento</label>
                <textarea wire:model="acontecimiento" rows="6" class="mt-1 block w-full rounded-md border-gray-300"
                          placeholder="Narrativa libre del hecho..."></textarea>
                @error('acontecimiento') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Artículos infringidos</label>
                <textarea wire:model="articulos_infringidos" rows="3" class="mt-1 block w-full rounded-md border-gray-300"
                          placeholder="Ej. Artículo 79, Punto 5..."></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Realizado por</label>
                    <input type="text" wire:model="realizado_por" class="mt-1 block w-full rounded-md border-gray-300">
                    @error('realizado_por') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Discutido con</label>
                    <input type="text" wire:model="discutido_con" class="mt-1 block w-full rounded-md border-gray-300">
                    @error('discutido_con') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Validado por</label>
                    <input type="text" wire:model="validado_por" class="mt-1 block w-full rounded-md border-gray-300">
                    @error('validado_por') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <x-firma-pad wire-model="firma_realizado_base64" label="Firma — Realizado por" />
                    @error('firma_realizado_base64') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-firma-pad wire-model="firma_discutido_base64" label="Firma — Discutido con" />
                    @error('firma_discutido_base64') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-firma-pad wire-model="firma_validado_base64" label="Firma — Validado por" />
                    @error('firma_validado_base64') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex justify-end">
                <button wire:click="guardar" class="bg-green-600 text-white px-4 py-2 rounded-md">
                    Guardar reporte
                </button>
            </div>
        </div>
    </div>
</div>
