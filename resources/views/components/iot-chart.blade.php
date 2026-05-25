@props(['id', 'label', 'color', 'unit'])

<div class="glass-card p-4 h-full flex flex-col">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-white/70 text-sm font-medium">{{ $label }}</h3>
        <span class="text-xs px-2 py-1 rounded bg-white/5 text-white/50">{{ $unit }}</span>
    </div>
    <div class="flex-1 relative min-h-[150px]">
        <canvas id="{{ $id }}"></canvas>
    </div>
</div>