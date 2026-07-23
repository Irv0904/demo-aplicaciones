<x-guest-layout>
    <div class="text-center mb-8">
        <img src="{{ asset('images/auth/logo-horizontal.png') }}" alt="Mercados Nacionales de la Cadena de Frío, S.A." class="h-14 mx-auto mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Calidad de Productos</h1>
        <p class="text-gray-500 mt-1">Inicia sesión para continuar</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm text-gray-700 mb-1">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-sm text-gray-700">Contraseña</label>
                @if (Route::has('password.request'))
                    <a class="text-sm text-blue-600 hover:text-blue-800" href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Recuérdame</span>
            </label>
        </div>

        <div class="flex items-center justify-between gap-3 mt-6">
            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                    class="inline-flex justify-center flex-1 px-4 py-2 border border-gray-300 rounded-md text-sm font-semibold uppercase tracking-wide text-gray-700 hover:bg-gray-50 transition">
                    Crear cuenta
                </a>
            @endif

            <button type="submit"
                class="inline-flex justify-center flex-1 px-4 py-2 bg-green-600 border border-transparent rounded-md text-sm font-semibold uppercase tracking-wide text-white hover:bg-green-700 transition">
                Iniciar sesión
            </button>
        </div>
    </form>
</x-guest-layout>
