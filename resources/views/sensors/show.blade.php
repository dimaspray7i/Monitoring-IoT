<x-app-layout>
    <div class="animate-fade-in">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('sensors.index') }}" class="text-blue-400 hover:text-blue-300 flex items-center gap-2 mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Kembali
                </a>
                <h1 class="text-3xl font-bold text-white">{{ $sensor->sensor_name }}</h1>
                <p class="text-white/50 mt-1">{{ $sensor->device->device_name }} • {{ $sensor->sensor_type }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('sensors.edit', $sensor->id) }}" class="btn-primary flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Sensor Info -->
            <div class="glass-card p-6">
                <h3 class="text-white/60 text-sm font-medium mb-4">Informasi Sensor</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-white/50 text-xs mb-1">Tipe Sensor</p>
                        <p class="text-white font-semibold capitalize">{{ $sensor->sensor_type }}</p>
                    </div>
                    <div>
                        <p class="text-white/50 text-xs mb-1">Unit</p>
                        <p class="text-white font-semibold">{{ $sensor->unit }}</p>
                    </div>
                    <div>
                        <p class="text-white/50 text-xs mb-1">Pin Number</p>
                        <p class="text-white font-semibold font-mono">{{ $sensor->pin_number }}</p>
                    </div>
                    <div>
                        <p class="text-white/50 text-xs mb-1">Status</p>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                            {{ $sensor->is_active ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-gray-500/10 text-gray-400 border border-gray-500/20' }}">
                            {{ $sensor->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Current Value -->
            <div class="glass-card p-6">
                <h3 class="text-white/60 text-sm font-medium mb-4">Nilai Terkini</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-white/50 text-xs mb-2">Nilai</p>
                        <p class="text-4xl font-bold text-white">
                            {{ $sensor->currentValue() ?? '-' }}
                            <span class="text-lg text-white/60">{{ $sensor->unit }}</span>
                        </p>
                    </div>
                    <div>
                        <p class="text-white/50 text-xs mb-1">Status</p>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium
                            {{ match($sensor->getStatus()) {
                                'critical' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                'warning' => 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20',
                                'normal' => 'bg-green-500/10 text-green-400 border border-green-500/20',
                                default => 'bg-gray-500/10 text-gray-400 border border-gray-500/20',
                            } }}">
                            <span class="w-2 h-2 rounded-full {{ match($sensor->getStatus()) {
                                'critical' => 'bg-red-400',
                                'warning' => 'bg-yellow-400',
                                'normal' => 'bg-green-400',
                                default => 'bg-gray-400',
                            } }}"></span>
                            {{ ucfirst($sensor->getStatus()) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Thresholds -->
            <div class="glass-card p-6">
                <h3 class="text-white/60 text-sm font-medium mb-4">Threshold</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-white/50 text-xs mb-1">Min</p>
                        <p class="text-white font-semibold">{{ $sensor->min_threshold ?? '-' }} {{ $sensor->unit }}</p>
                    </div>
                    <div>
                        <p class="text-white/50 text-xs mb-1">Max</p>
                        <p class="text-white font-semibold">{{ $sensor->max_threshold ?? '-' }} {{ $sensor->unit }}</p>
                    </div>
                    <div class="pt-2">
                        @if($sensor->min_threshold && $sensor->max_threshold)
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="bg-gradient-to-r from-green-500 to-red-500 h-2 rounded-full"
                                     style="width: {{ (($sensor->currentValue() ?? $sensor->min_threshold) - $sensor->min_threshold) / ($sensor->max_threshold - $sensor->min_threshold) * 100 }}%"></div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="glass-card p-6 mb-6">
            <h3 class="text-xl font-bold text-white mb-4">Grafik Real-time (24 Jam)</h3>
            <div class="relative h-80 w-full">
                <div id="chartSkeleton" class="absolute inset-0 flex items-center justify-center">
                    @include('components.skeleton', ['width' => 'w-full', 'height' => 'h-80', 'rounded' => 'rounded-lg'])
                </div>
                <canvas id="sensorChart" style="display:none;"></canvas>
            </div>
        </div>

        <!-- Recent Readings -->
        <div class="glass-card p-6">
            <h3 class="text-xl font-bold text-white mb-4">Data Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-white/60">
                            <th class="p-2 text-left">Waktu</th>
                            <th class="p-2 text-right">Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($sensor->readings as $reading)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-2 text-white/70">{{ $reading->recorded_at->format('d/m/Y H:i:s') }}</td>
                            <td class="p-2 text-right text-white font-semibold">{{ $reading->value }} {{ $reading->unit }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="p-8 text-center text-white/30">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch(`/api/chart-data/{{ $sensor->id }}`)
                .then(response => response.json())
                    .then(data => {
                    const canvas = document.getElementById('sensorChart');
                    const ctx = canvas.getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: data,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    labels: {
                                        color: 'rgba(255, 255, 255, 0.7)'
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    grid: {
                                        color: 'rgba(255, 255, 255, 0.05)'
                                    },
                                    ticks: {
                                        color: 'rgba(255, 255, 255, 0.5)'
                                    }
                                },
                                x: {
                                    grid: {
                                        color: 'rgba(255, 255, 255, 0.05)'
                                    },
                                    ticks: {
                                        color: 'rgba(255, 255, 255, 0.5)'
                                    }
                                }
                            }
                        }
                    });
                    // gracefully fade skeleton out and fade canvas in
                    const sk = document.getElementById('chartSkeleton');
                    if (sk) {
                        sk.classList.add('iot-fade');
                        // trigger fade to transparent
                        requestAnimationFrame(() => sk.classList.add('iot-hidden'));
                        setTimeout(() => { sk.remove(); }, 420);
                    }
                    if (canvas) {
                        canvas.style.display = 'block';
                        canvas.classList.add('iot-fade', 'iot-hidden');
                        // allow layout, then remove hidden to fade in
                        requestAnimationFrame(() => requestAnimationFrame(() => canvas.classList.remove('iot-hidden')));
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
</x-app-layout>
