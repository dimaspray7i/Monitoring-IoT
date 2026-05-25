<x-app-layout>
    <div class="animate-fade-in">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white">Manajemen Sensor</h1>
                <p class="text-white/50 mt-1">Pantau dan kelola sensor IoT Anda</p>
            </div>
            <a href="{{ route('sensors.create') }}" class="btn-primary flex items-center gap-2 shadow-glow-red w-full sm:w-fit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Sensor</span>
            </a>
        </div>

        <!-- Filters -->
        <div class="glass-card p-4 mb-6">
            <form method="GET" action="{{ route('sensors.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Cari Sensor</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama sensor..." 
                           class="input-iot w-full">
                </div>

                <!-- Device Filter -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Device</label>
                    <select name="device_id" class="input-iot w-full">
                        <option value="">-- Semua Device --</option>
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->device_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Type Filter -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Tipe Sensor</label>
                    <select name="type" class="input-iot w-full">
                        <option value="">-- Semua Tipe --</option>
                        <option value="temperature" {{ request('type') === 'temperature' ? 'selected' : '' }}>Temperature</option>
                        <option value="humidity" {{ request('type') === 'humidity' ? 'selected' : '' }}>Humidity</option>
                        <option value="current" {{ request('type') === 'current' ? 'selected' : '' }}>Current</option>
                        <option value="voltage" {{ request('type') === 'voltage' ? 'selected' : '' }}>Voltage</option>
                        <option value="gas" {{ request('type') === 'gas' ? 'selected' : '' }}>Gas</option>
                        <option value="pressure" {{ request('type') === 'pressure' ? 'selected' : '' }}>Pressure</option>
                        <option value="light" {{ request('type') === 'light' ? 'selected' : '' }}>Light</option>
                        <option value="motion" {{ request('type') === 'motion' ? 'selected' : '' }}>Motion</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="btn-primary flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Filter
                    </button>
                    <a href="{{ route('sensors.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="glass-card overflow-hidden">
            <div class="relative">
                <div id="sensorsSkeleton" class="absolute inset-0 flex items-center justify-center">
                    @include('components.skeleton', ['width' => 'w-11/12', 'height' => 'h-40', 'rounded' => 'rounded-lg'])
                </div>
                <div class="overflow-x-auto iot-fade iot-hidden" id="sensorsTableWrap">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/10 text-white/60 text-sm uppercase tracking-wider">
                            <th class="p-4 text-left font-medium">Sensor Info</th>
                            <th class="p-4 text-left font-medium">Device</th>
                            <th class="p-4 text-left font-medium">Tipe</th>
                            <th class="p-4 text-left font-medium">Status</th>
                            <th class="p-4 text-left font-medium">Value</th>
                            <th class="p-4 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 stagger-list">
                        @forelse($sensors as $sensor)
                        <tr class="stagger-item hover:bg-white/5 transition-colors group" style="--i: {{ $loop->index }}">
                            <td class="p-4">
                                <div>
                                    <p class="text-white font-semibold">{{ $sensor->sensor_name }}</p>
                                    <p class="text-xs text-white/40 font-mono">Pin: {{ $sensor->pin_number }}</p>
                                </div>
                            </td>
                            <td class="p-4 text-white/70">
                                <a href="{{ route('sensors.index', ['device_id' => $sensor->device_id]) }}" class="hover:text-white">
                                    {{ $sensor->device->device_name }}
                                </a>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded bg-white/5 text-xs text-white/60 uppercase border border-white/5">
                                    {{ $sensor->sensor_type }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                    {{ $sensor->is_active ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-gray-500/10 text-gray-400 border border-gray-500/20' }}">
                                    {{ $sensor->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div>
                                    <p class="text-white font-semibold">
                                        {{ $sensor->currentValue() ?? '-' }} {{ $sensor->unit }}
                                    </p>
                                    <p class="text-xs text-white/40">{{ $sensor->getStatus() }}</p>
                                </div>
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex flex-wrap items-center justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('sensors.show', $sensor->id) }}" class="p-2 rounded-lg hover:bg-green-500/20 text-green-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <a href="{{ route('sensors.edit', $sensor->id) }}" class="p-2 rounded-lg hover:bg-blue-500/20 text-blue-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('sensors.destroy', $sensor->id) }}" method="POST" onsubmit="return confirm('Yakin hapus sensor ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg hover:bg-red-500/20 text-red-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-white/30">
                                <p class="text-lg">Belum ada sensor.</p>
                                <a href="{{ route('sensors.create') }}" class="text-blue-400 hover:text-blue-300 mt-2 inline-block">Tambah sensor baru</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($sensors->hasPages())
                <div class="p-4 border-t border-white/5">
                    {{ $sensors->links() }}
                </div>
            @endif
            </div>
        </div>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const sk = document.getElementById('sensorsSkeleton');
            const wrap = document.getElementById('sensorsTableWrap');
            if (wrap) {
                requestAnimationFrame(() => {
                    wrap.classList.remove('iot-hidden');
                    if (sk) { sk.classList.add('iot-hidden'); setTimeout(()=> sk.remove(), 420); }
                });
            }
        });
    </script>
    </div>
</x-app-layout>
