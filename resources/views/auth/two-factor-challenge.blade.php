<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Ingresá el código de 6 dígitos de tu app de autenticación para continuar.') }}
    </div>

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf

        <div>
            <x-input-label for="codigo" :value="__('Código de verificación')" />
            <x-text-input id="codigo" class="block mt-1 w-full" type="text" name="codigo"
                          inputmode="numeric" autocomplete="one-time-code" required autofocus />
            <x-input-error :messages="$errors->get('codigo')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('Verificar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
