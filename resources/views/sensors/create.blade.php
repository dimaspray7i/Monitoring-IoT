<x-app-layout>
    <div class="animate-fade-in max-w-3xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('sensors.index') }}" class="text-blue-400 hover:text-blue-300 flex items-center gap-2 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Sensor
            </a>
            <h1 class="text-3xl font-bold text-white">Tambah Sensor Baru</h1>
            <p class="text-white/50 mt-1">Tambahkan sensor IoT ke device Anda</p>
        </div>

        <!-- Form -->
        <div class="glass-card p-6">
            <form action="{{ route('sensors.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Device Selection -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Device *</label>
                    <select name="device_id" class="input-iot w-full @error('device_id') border-red-500 @enderror" required>
                        <option value="">-- Pilih Device --</option>
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->device_name }} ({{ $device->device_code }})
                            </option>
                        @endforeach
                    </select>
                    @error('device_id')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sensor Name -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Nama Sensor *</label>
                    <input type="text" name="sensor_name" value="{{ old('sensor_name') }}" 
                           class="input-iot w-full @error('sensor_name') border-red-500 @enderror" 
                           placeholder="Contoh: Suhu Ruang Server" required>
                    @error('sensor_name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Sensor Type -->
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Tipe Sensor *</label>
                        <select name="sensor_type" class="input-iot w-full @error('sensor_type') border-red-500 @enderror" required>
                            <option value="">-- Pilih Tipe --</option>
                            @foreach($sensorTypes as $key => $label)
                                <option value="{{ $key }}" {{ old('sensor_type') === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('sensor_type')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unit -->
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Unit *</label>
                        <input type="text" name="unit" value="{{ old('unit') }}" 
                               class="input-iot w-full @error('unit') border-red-500 @enderror" 
                               placeholder="°C, %, A, V, ppm" required>
                        @error('unit')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Pin Number -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Pin Number *</label>
                    <input type="text" name="pin_number" value="{{ old('pin_number') }}" 
                           class="input-iot w-full @error('pin_number') border-red-500 @enderror" 
                           placeholder="GPIO4, A0, D1, etc." required>
                    @error('pin_number')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Min Threshold -->
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Min Threshold</label>
                        <input type="number" step="0.01" name="min_threshold" value="{{ old('min_threshold') }}" 
                               class="input-iot w-full @error('min_threshold') border-red-500 @enderror" 
                               placeholder="18.00">
                        @error('min_threshold')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Threshold -->
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Max Threshold</label>
                        <input type="number" step="0.01" name="max_threshold" value="{{ old('max_threshold') }}" 
                               class="input-iot w-full @error('max_threshold') border-red-500 @enderror" 
                               placeholder="30.00">
                        @error('max_threshold')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <a href="{{ route('sensors.index') }}" class="btn-secondary w-full sm:flex-1">Batal</a>
                    <button type="submit" class="btn-primary w-full sm:flex-1">Simpan Sensor</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
