<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-6">

    @if ($passwordGenerada)
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm rounded-md p-3">
            Usuario creado. Contraseña temporal para <strong>{{ $passwordParaEmail }}</strong>:
            <code class="font-mono">{{ $passwordGenerada }}</code>
            — compartila de forma segura, no queda visible de nuevo. El usuario deberá activar 2FA en su primer inicio de sesión.
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="font-semibold text-gray-700 mb-3">Nuevo usuario</h3>
        <form wire:submit="crearUsuario" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-xs text-gray-500">Nombre</label>
                <input type="text" wire:model="nombre" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                @error('nombre') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs text-gray-500">Correo</label>
                <input type="email" wire:model="email" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                @error('email') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs text-gray-500">Rol</label>
                <select wire:model="rol" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    <option value="inspector">Supervisor / Inspector de Calidad</option>
                    <option value="administrador">Administrador</option>
                    <option value="tecnico">Técnico</option>
                </select>
            </div>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Crear usuario</button>
        </form>
    </div>

    <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
        <h3 class="font-semibold text-gray-700 mb-3">Usuarios</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="pb-2">Nombre</th>
                    <th class="pb-2">Correo</th>
                    <th class="pb-2">Rol</th>
                    <th class="pb-2">2FA</th>
                    <th class="pb-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usuarios as $usuario)
                    <tr class="border-b">
                        <td class="py-2">{{ $usuario->name }}</td>
                        <td class="py-2">{{ $usuario->email }}</td>
                        <td class="py-2">{{ $usuario->roles->pluck('name')->join(', ') ?: '—' }}</td>
                        <td class="py-2">{{ $usuario->google2fa_enabled ? 'Activo' : 'Pendiente' }}</td>
                        <td class="py-2 text-right">
                            @if ($usuario->id !== auth()->id())
                                <button wire:click="eliminarUsuario({{ $usuario->id }})"
                                        wire:confirm="¿Eliminar este usuario?"
                                        class="text-red-500 text-sm">Eliminar</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
