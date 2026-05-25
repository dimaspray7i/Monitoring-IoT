<x-app-layout>
    <div class="animate-fade-in max-w-3xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('sensors.index') }}" class="text-blue-400 hover:text-blue-300 flex items-center gap-2 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Sensor
            </a>
            <h1 class="text-3xl font-bold text-white">Edit Sensor</h1>
            <p class="text-white/50 mt-1">{{ $sensor->sensor_name }}</p>
        </div>

        <!-- Form -->
        <div class="glass-card p-6">
            <form action="{{ route('sensors.update', $sensor->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Device Info (Read-only) -->
                <div class="p-4 bg-white/5 rounded-lg border border-white/10">
                    <p class="text-sm text-white/70">Device</p>
                    <p class="text-white font-semibold">{{ $sensor->device->device_name }}</p>
                </div>

                <!-- Sensor Name -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Nama Sensor *</label>
                    <input type="text" name="sensor_name" value="{{ old('sensor_name', $sensor->sensor_name) }}" 
                           class="input-iot w-full @error('sensor_name') border-red-500 @enderror" required>
                    @error('sensor_name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Sensor Type -->
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Tipe Sensor *</label>
                        <select name="sensor_type" class="input-iot w-full @error('sensor_type') border-red-500 @enderror" required>
                            @foreach($sensorTypes as $key => $label)
                                <option value="{{ $key }}" {{ old('sensor_type', $sensor->sensor_type) === $key ? 'selected' : '' }}>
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
                        <input type="text" name="unit" value="{{ old('unit', $sensor->unit) }}" 
                               class="input-iot w-full @error('unit') border-red-500 @enderror" required>
                        @error('unit')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Pin Number -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Pin Number *</label>
                    <input type="text" name="pin_number" value="{{ old('pin_number', $sensor->pin_number) }}" 
                           class="input-iot w-full @error('pin_number') border-red-500 @enderror" required>
                    @error('pin_number')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Min Threshold -->
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Min Threshold</label>
                        <input type="number" step="0.01" name="min_threshold" 
                               value="{{ old('min_threshold', $sensor->min_threshold) }}" 
                               class="input-iot w-full @error('min_threshold') border-red-500 @enderror">
                        @error('min_threshold')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Threshold -->
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Max Threshold</label>
                        <input type="number" step="0.01" name="max_threshold" 
                               value="{{ old('max_threshold', $sensor->max_threshold) }}" 
                               class="input-iot w-full @error('max_threshold') border-red-500 @enderror">
                        @error('max_threshold')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           {{ old('is_active', $sensor->is_active) ? 'checked' : '' }} 
                           class="rounded cursor-pointer">
                    <label for="is_active" class="text-white/70 cursor-pointer">Sensor Aktif</label>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <a href="{{ route('sensors.index') }}" class="btn-secondary w-full sm:flex-1">Batal</a>
                    <button type="submit" class="btn-primary w-full sm:flex-1">Update Sensor</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
