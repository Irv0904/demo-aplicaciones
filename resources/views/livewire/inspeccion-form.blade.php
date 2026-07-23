<div>
    <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">{{ $this->tituloTipo }}</h2>

        {{-- ================= PASO 1: FORMULARIO (solo el inspector) ================= --}}
        @if ($step === 1)
            <div class="bg-white shadow rounded-lg p-6 space-y-6">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Datos generales</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha</label>
                            <input type="text" value="{{ \Illuminate\Support\Carbon::parse($fecha)->format('d/m/Y') }}" readonly disabled
                                   class="mt-1 block w-full rounded-md border-gray-200 bg-gray-100 text-gray-600">
                            <p class="text-xs text-gray-400 mt-1">Se toma automáticamente del día en que se abrió el formulario y no puede cambiarse.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo de inspección</label>
                            <select wire:model="tipo_visita" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @foreach (\App\Models\Inspeccion::TIPOS_VISITA as $valor => $etiqueta)
                                    <option value="{{ $valor }}">{{ $etiqueta }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if ($tipo === \App\Models\Inspeccion::TIPO_AREAS_ABIERTAS)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Zona (área abierta)</label>
                                <input type="text" wire:model="zona_texto" placeholder="Ej. Entrada Norte, Parqueo B..."
                                       class="mt-1 block w-full rounded-md border-gray-300" required>
                                @error('zona_texto') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                <p class="text-xs text-gray-400 mt-1">No aplica un módulo/nave: el inspector debe indicar el área manualmente.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tolda</label>
                                <input type="text" wire:model="tolda" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @error('tolda') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                        @else
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Zona</label>
                                <select wire:model.live="zona_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                                    <option value="">-- Seleccionar --</option>
                                    @foreach ($this->zonas as $zona)
                                        <option value="{{ $zona->id }}">{{ $zona->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('zona_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Módulo / Nave-Área</label>
                                <select wire:model.live="modulo_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                                    <option value="">-- Seleccionar --</option>
                                    @foreach ($this->modulos as $modulo)
                                        <option value="{{ $modulo->id }}">{{ $modulo->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('modulo_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Arrendatario</label>
                                <input type="text" wire:model="arrendatario" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @error('arrendatario') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Administrador</label>
                                <input type="text" wire:model="administrador" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @error('administrador') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Celular / correo</label>
                                <input type="text" wire:model="celular_correo" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @error('celular_correo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Actividad del local</label>
                                <input type="text" wire:model="actividad_local" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @error('actividad_local') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        @if ($tipo === \App\Models\Inspeccion::TIPO_RESTAURANTE)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nombre del restaurante</label>
                                <input type="text" wire:model="nombre_restaurante" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @error('nombre_restaurante') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Checklist dinámico por sección --}}
                @error('checklist')
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-md p-3">{{ $message }}</div>
                @enderror
                @foreach ($this->checklistPorSeccion as $seccion => $items)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">{{ $seccion }}</h3>
                        <div class="space-y-2">
                            @foreach ($items as $item)
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2 border-b pb-2">
                                    <div class="flex-1 text-sm text-gray-700">
                                        @if ($item->codigo) <span class="text-gray-400">{{ $item->codigo }}</span> @endif
                                        {{ $item->descripcion }}
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <label class="text-sm flex items-center gap-1">
                                            <input type="checkbox"
                                                   @checked($checklist[$item->id]['conforme'] === true)
                                                   wire:click="marcarChecklist({{ $item->id }}, true)">
                                            Conforme
                                        </label>
                                        <label class="text-sm flex items-center gap-1">
                                            <input type="checkbox"
                                                   @checked($checklist[$item->id]['conforme'] === false)
                                                   wire:click="marcarChecklist({{ $item->id }}, false)">
                                            No conforme
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                @if ($tipo === \App\Models\Inspeccion::TIPO_CUARTO_FRIO)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Inspección de cuarto frío</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Temperatura (°C)</label>
                                <input type="number" step="0.1" wire:model="cf_temperatura" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @error('cf_temperatura') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pallets de plástico</label>
                                <select wire:model="cf_pallets_plastico" class="mt-1 block w-full rounded-md border-gray-300" required>
                                    <option value="">--</option>
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                                @error('cf_pallets_plastico') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Aceptable</label>
                                <select wire:model="cf_aceptable" class="mt-1 block w-full rounded-md border-gray-300" required>
                                    <option value="">--</option>
                                    <option value="1">Aceptable</option>
                                    <option value="0">No aceptable</option>
                                </select>
                                @error('cf_aceptable') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @endif

                @if (in_array($tipo, [\App\Models\Inspeccion::TIPO_MODULO, \App\Models\Inspeccion::TIPO_CUARTO_FRIO, \App\Models\Inspeccion::TIPO_AREAS_ABIERTAS]))
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Propiedades organolépticas</h3>

                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="pb-2 pr-4">Producto</th>
                                    <th class="pb-2 pr-4">Olor</th>
                                    <th class="pb-2 pr-4">Textura</th>
                                    <th class="pb-2 pr-4">Color</th>
                                    <th class="pb-2">Otros — productos sin conformidad<br><span class="font-normal text-xs">(insectos, hongos, gusanos, etc.)</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="pr-4 py-2 align-top">
                                        <select wire:model="organoleptico_producto" class="w-full rounded-md border-gray-300 text-sm">
                                            <option value="">-- Seleccionar --</option>
                                            @foreach (\App\Models\Inspeccion::PRODUCTOS_ORGANOLEPTICOS as $producto)
                                                <option value="{{ $producto }}">{{ $producto }}</option>
                                            @endforeach
                                        </select>
                                        @error('organoleptico_producto') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                                    </td>
                                    <td class="pr-4 py-2 align-top">
                                        <select wire:model="organoleptico_olor_conforme" class="w-full rounded-md border-gray-300 text-sm">
                                            <option value="">--</option>
                                            <option value="1">Conforme</option>
                                            <option value="0">No conforme</option>
                                        </select>
                                        @error('organoleptico_olor_conforme') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                                    </td>
                                    <td class="pr-4 py-2 align-top">
                                        <select wire:model="organoleptico_textura_conforme" class="w-full rounded-md border-gray-300 text-sm">
                                            <option value="">--</option>
                                            <option value="1">Conforme</option>
                                            <option value="0">No conforme</option>
                                        </select>
                                        @error('organoleptico_textura_conforme') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                                    </td>
                                    <td class="pr-4 py-2 align-top">
                                        <select wire:model="organoleptico_color_conforme" class="w-full rounded-md border-gray-300 text-sm">
                                            <option value="">--</option>
                                            <option value="1">Conforme</option>
                                            <option value="0">No conforme</option>
                                        </select>
                                        @error('organoleptico_color_conforme') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                                    </td>
                                    <td class="py-2 align-top">
                                        <input type="text" wire:model="organoleptico_no_conformidad"
                                               placeholder="Describir si aplica"
                                               class="w-full rounded-md border-gray-300 text-sm">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif

                @if (in_array($tipo, [\App\Models\Inspeccion::TIPO_MODULO, \App\Models\Inspeccion::TIPO_CUARTO_FRIO]))
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Productos importados</h3>
                        <div class="space-y-2">
                            @foreach ($productosImportados as $i => $producto)
                                <div class="grid grid-cols-2 sm:grid-cols-6 gap-2 items-end border-b pb-2">
                                    <div>
                                        <label class="block text-xs text-gray-500">Ítem</label>
                                        <input type="text" wire:model="productosImportados.{{ $i }}.item" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500">Empresa</label>
                                        <input type="text" wire:model="productosImportados.{{ $i }}.empresa" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500">País de procedencia</label>
                                        <input type="text" wire:model="productosImportados.{{ $i }}.pais_procedencia" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500">F. cosecha</label>
                                        <input type="date" wire:model="productosImportados.{{ $i }}.fecha_cosecha" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500">F. empaque</label>
                                        <input type="date" wire:model="productosImportados.{{ $i }}.fecha_empaque" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    </div>
                                    <div class="flex gap-1">
                                        <div class="flex-1">
                                            <label class="block text-xs text-gray-500">F. vencimiento</label>
                                            <input type="date" wire:model="productosImportados.{{ $i }}.fecha_vencimiento" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                        </div>
                                        <button type="button" wire:click="removeProductoImportado({{ $i }})" class="text-red-500 text-sm">✕</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" wire:click="addProductoImportado" class="mt-2 text-sm text-indigo-600 underline">
                            + Agregar producto
                        </button>
                    </div>
                @endif

                <div>
                    <h3 class="font-semibold text-gray-700 mb-3">Empleados</h3>
                    <div class="space-y-4">
                        @foreach ($empleados as $i => $empleado)
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Empleado {{ $i + 1 }}</span>
                                    <button type="button" wire:click="removeEmpleado({{ $i }})" class="text-red-500 text-xs hover:text-red-700">✕ Quitar</button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <label class="block text-xs text-gray-500">Nombre</label>
                                        <input type="text" wire:model="empleados.{{ $i }}.nombre" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500">Cédula</label>
                                        <input type="text" wire:model="empleados.{{ $i }}.cedula" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="rounded-md bg-green-50 border border-green-200 p-3">
                                        <label class="text-sm font-medium text-green-800 flex items-center gap-2">
                                            <input type="checkbox" wire:model="empleados.{{ $i }}.carnet_manipulador_verde" class="rounded text-green-600">
                                            Carnet de manipulador (verde)
                                        </label>
                                        <div class="mt-2">
                                            <label class="block text-xs text-green-700">Fecha de vencimiento</label>
                                            <input type="date" wire:model="empleados.{{ $i }}.fecha_vencimiento_carnet_verde" class="mt-1 block w-full rounded-md border-green-300 text-sm">
                                        </div>
                                    </div>

                                    <div class="rounded-md bg-gray-50 border border-gray-300 p-3">
                                        <label class="text-sm font-medium text-gray-700 flex items-center gap-2">
                                            <input type="checkbox" wire:model="empleados.{{ $i }}.carnet_salud_blanco" class="rounded text-gray-600">
                                            Carnet de salud (blanco)
                                        </label>
                                        <div class="mt-2">
                                            <label class="block text-xs text-gray-500">Fecha de vencimiento</label>
                                            <input type="date" wire:model="empleados.{{ $i }}.fecha_vencimiento_carnet_blanco" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" wire:click="addEmpleado" class="mt-3 text-sm text-indigo-600 underline">
                        + Agregar empleado
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Observaciones</label>
                    <textarea wire:model="observaciones" rows="3" class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                </div>

                <div class="flex justify-end">
                    <button wire:click="continuarAFirmaArrendatario" class="bg-indigo-600 text-white px-4 py-2 rounded-md">
                        Continuar a firma →
                    </button>
                </div>
            </div>
        @endif

        {{-- ================= PASO 2: FIRMA DEL ARRENDATARIO (pantalla para pasarle el dispositivo) ================= --}}
        @if ($step === 2)
            <div class="bg-white shadow rounded-lg p-6 space-y-4">
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm rounded-md p-3">
                    Pasále el dispositivo al arrendatario o administrador del módulo solo en esta pantalla.
                    No necesita cuenta ni ver el checklist: únicamente firma aquí.
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre de quien firma</label>
                    <input type="text" wire:model="firma_arrendatario_nombre" class="mt-1 block w-full rounded-md border-gray-300"
                           @if($modulo_id) readonly disabled @endif>
                    @error('firma_arrendatario_nombre') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    @if($modulo_id)
                        <p class="text-xs text-gray-400 mt-1">Tomado automáticamente de los datos del módulo.</p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Cédula</label>
                    <input type="text" wire:model="firma_arrendatario_cedula" class="mt-1 block w-full rounded-md border-gray-300"
                           @if($modulo_id) readonly disabled @endif>
                    @if($modulo_id)
                        <p class="text-xs text-gray-400 mt-1">Tomado automáticamente de los datos del módulo.</p>
                    @endif
                </div>

                <x-firma-pad wire-model="firma_arrendatario_base64" label="Firma del arrendatario / administrador" />
                @error('firma_arrendatario_base64') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror

                <div class="flex justify-between">
                    <button wire:click="volver" class="text-gray-500 px-4 py-2">← Volver</button>
                    <button wire:click="confirmarFirmaArrendatario" class="bg-indigo-600 text-white px-4 py-2 rounded-md">
                        Confirmar firma →
                    </button>
                </div>
            </div>
        @endif

        {{-- ================= PASO 3: FIRMA DEL REPRESENTANTE DE MERCA PANAMÁ ================= --}}
        @if ($step === 3)
            <div class="bg-white shadow rounded-lg p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Supervisor de Calidad</label>
                    <input type="text" value="{{ $firma_representante_nombre }}" readonly disabled
                           class="mt-1 block w-full rounded-md border-gray-200 bg-gray-100 text-gray-600">
                    <p class="text-xs text-gray-400 mt-1">Se toma automáticamente de tu cuenta y no puede editarse. No requiere firma manual: al guardar, la inspección queda registrada a tu nombre.</p>
                </div>

                <div class="flex justify-between">
                    <button wire:click="volver" class="text-gray-500 px-4 py-2">← Volver</button>
                    <button wire:click="guardar" class="bg-green-600 text-white px-4 py-2 rounded-md">
                        Guardar inspección
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>
