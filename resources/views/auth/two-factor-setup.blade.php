<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Por seguridad, este módulo requiere autenticación de dos factores (2FA). Escaneá este código QR con tu app de autenticación (Google Authenticator, Authy, etc.) y luego ingresá el código de 6 dígitos para activar tu cuenta.') }}
    </div>

    <div class="flex justify-center mb-4">
        <img src="{{ $qrCodeInline }}" alt="Código QR para 2FA" width="200" height="200">
    </div>

    <div class="mb-4 text-xs text-gray-500 text-center">
        {{ __('¿No podés escanear? Ingresá esta clave manualmente:') }}
        <code class="block mt-1 font-mono">{{ $secret }}</code>
    </div>

    <form method="POST" action="{{ route('two-factor.confirm') }}">
        @csrf

        <div>
            <x-input-label for="codigo" :value="__('Código de verificación')" />
            <x-text-input id="codigo" class="block mt-1 w-full" type="text" name="codigo"
                          inputmode="numeric" autocomplete="one-time-code" required autofocus />
            <x-input-error :messages="$errors->get('codigo')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('Activar y continuar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
