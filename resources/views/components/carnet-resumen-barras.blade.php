@props(['titulo', 'resumen', 'diasAlerta'])

@php
    $total = max(array_sum($resumen), 1);
    $filas = [
        ['label' => 'Vencidos', 'valor' => $resumen['vencido'], 'dot' => 'bg-red-500', 'barra' => 'bg-red-500'],
        ['label' => 'Próximos a vencer (< '.$diasAlerta.' días)', 'valor' => $resumen['proximo'], 'dot' => 'bg-amber-500', 'barra' => 'bg-amber-500'],
        ['label' => 'Al día (> '.$diasAlerta.' días)', 'valor' => $resumen['bien'], 'dot' => 'bg-green-500', 'barra' => 'bg-green-500'],
    ];
@endphp

<div class="bg-white shadow rounded-lg p-6">
    <h3 class="font-semibold text-gray-700 mb-4">{{ $titulo }}</h3>
    <div class="space-y-4">
        @foreach ($filas as $fila)
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm text-gray-700 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $fila['dot'] }} shrink-0"></span>
                        {{ $fila['label'] }}
                    </span>
                    <span class="text-sm font-semibold text-gray-800">{{ $fila['valor'] }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-6 overflow-hidden">
                    <div class="h-6 rounded-full {{ $fila['barra'] }}"
                         style="width: {{ $fila['valor'] > 0 ? max(3, round($fila['valor'] / $total * 100)) : 0 }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
</div>
