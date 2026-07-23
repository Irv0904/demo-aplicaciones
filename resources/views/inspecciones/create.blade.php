<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nueva inspección
        </h2>
    </x-slot>

    <livewire:inspeccion-form :tipo="$tipo" :key="$tipo" />
</x-app-layout>
