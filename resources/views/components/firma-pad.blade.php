@props(['wireModel', 'label' => 'Firma'])

<div
    x-data="{
        pad: null,
        init() {
            this.pad = new SignaturePad(this.$refs.canvas, { backgroundColor: 'rgb(255,255,255)' });
            this.resize();
            window.addEventListener('resize', () => this.resize());
            this.pad.addEventListener('endStroke', () => this.guardarTrazo());
        },
        resize() {
            const canvas = this.$refs.canvas;
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext('2d').scale(ratio, ratio);
            this.pad.clear();
        },
        actualizar(value) {
            this.$refs.input.value = value;
            this.$refs.input.dispatchEvent(new Event('input'));
        },
        limpiar() {
            this.pad.clear();
            this.actualizar('');
        },
        guardarTrazo() {
            this.actualizar(this.pad.isEmpty() ? '' : this.pad.toDataURL('image/png'));
        }
    }"
    x-init="init()"
>
    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
    <canvas
        x-ref="canvas"
        class="border-2 border-gray-300 rounded-md w-full bg-white touch-none"
        style="height: 220px;"
    ></canvas>
    <input type="hidden" x-ref="input" wire:model="{{ $wireModel }}">
    <button type="button" @click="limpiar()" class="mt-2 text-sm text-gray-500 underline">
        Limpiar firma
    </button>
</div>
