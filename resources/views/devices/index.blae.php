<x-app-layout>
    <div class="animate-fade-in">
        
        <!-- Header Halaman -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white">Manajemen Device</h1>
                <p class="text-white/50 mt-1">Kelola perangkat IoT Anda (Tambah, Edit, Hapus)</p>
            </div>
            
            <!-- Tombol Tambah Device (Buka Modal) -->
            <button @click="$dispatch('open-modal', 'addDevice')" 
                    class="btn-primary flex items-center gap-2 shadow-glow-red">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Device</span>
            </button>
        </div>

        <!-- Notifikasi Sukses -->
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Glassmorphism -->
        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-white/60 text-sm uppercase tracking-wider">
                            <th class="p-4 font-medium">Device Info</th>
                            <th class="p-4 font-medium">Location</th>
                            <th class="p-4 font-medium">Type</th>
                            <th class="p-4 font-medium">Status</th>
                            <th class="p-4 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($devices as $device)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-iot-red-600/20 flex items-center justify-center text-iot-red-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-semibold">{{ $device->device_name }}</p>
                                        <p class="text-xs text-white/40 font-mono">{{ $device->device_code }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-white/70 text-sm">
                                {{ $device->location ?? '-' }}
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded bg-white/5 text-xs text-white/60 uppercase border border-white/5">
                                    {{ $device->device_type }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium 
                                    {{ $device->status == 'online' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $device->status == 'online' ? 'bg-green-400' : 'bg-red-400' }}"></span>
                                    {{ ucfirst($device->status) }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <!-- Edit Button -->
                                    <button @click="$dispatch('open-modal', 'editDevice{{ $device->id }}')" 
                                            class="p-2 rounded-lg hover:bg-blue-500/20 text-blue-400 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    
                                    <!-- Delete Button -->
                                    <form action="{{ route('devices.destroy', $device->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus device ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg hover:bg-red-500/20 text-red-400 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-white/30">
                                <p class="text-lg">Belum ada device.</p>
                                <p class="text-sm mt-1">Klik tombol "Tambah Device" untuk memulai.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($devices->hasPages())
                <div class="p-4 border-t border-white/5 flex justify-center">
                    {{ $devices->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- ================= MODAL TAMBAH DEVICE ================= -->
    <div x-data="{ open: false }" @open-modal.window="if($event.detail == 'addDevice') open = true" 
         x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak style="display: none;">
        
        <!-- Backdrop Blur -->
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity" @click="open = false"></div>

        <!-- Modal Content -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg transform overflow-hidden rounded-2xl glass-card border border-white/10 p-6 shadow-2xl transition-all">
                
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Tambah Device Baru</h3>
                    <button @click="open = false" class="text-white/50 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('devices.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-white/70 mb-1">Nama Device</label>
                            <input type="text" name="device_name" class="input-iot" placeholder="Contoh: Sensor Suhu Gudang" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/70 mb-1">Kode Device (Unik)</label>
                            <input type="text" name="device_code" class="input-iot uppercase" placeholder="Contoh: ESP32-001" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/70 mb-1">Tipe Device</label>
                            <select name="device_type" class="input-iot">
                                <option value="esp32">ESP32</option>
                                <option value="arduino">Arduino</option>
                                <option value="raspberry">Raspberry Pi</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/70 mb-1">Lokasi</label>
                            <input type="text" name="location" class="input-iot" placeholder="Contoh: Ruang Server Lt.2">
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" @click="open = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary">Simpan Device</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL EDIT DEVICE (Looping) ================= -->
    @foreach($devices as $device)
    <div x-data="{ open: false }" @open-modal.window="if($event.detail == 'editDevice{{ $device->id }}') open = true" 
         x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak style="display: none;">
        
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity" @click="open = false"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg transform overflow-hidden rounded-2xl glass-card border border-white/10 p-6 shadow-2xl transition-all">
                
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Edit Device</h3>
                    <button @click="open = false" class="text-white/50 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('devices.update', $device->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-white/70 mb-1">Nama Device</label>
                            <input type="text" name="device_name" class="input-iot" value="{{ $device->device_name }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/70 mb-1">Kode Device</label>
                            <input type="text" class="input-iot bg-white/5 cursor-not-allowed" value="{{ $device->device_code }}" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/70 mb-1">Lokasi</label>
                            <input type="text" name="location" class="input-iot" value="{{ $device->location }}">
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" @click="open = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary">Update Device</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

</x-app-layout>