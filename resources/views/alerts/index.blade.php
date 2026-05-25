<x-app-layout>
    <div class="animate-fade-in">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white">Alert Management</h1>
                <p class="text-white/50 mt-1">Monitor dan kelola semua alert sistem</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="glass-card p-4 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Status</label>
                    <select name="status" class="input-iot w-full">
                        <option value="">-- Semua --</option>
                        <option value="unresolved" {{ request('status') === 'unresolved' ? 'selected' : '' }}>Unresolved</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    </select>
                </div>

                <!-- Read Status -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Read Status</label>
                    <select name="read" class="input-iot w-full">
                        <option value="">-- Semua --</option>
                        <option value="unread" {{ request('read') === 'unread' ? 'selected' : '' }}>Unread</option>
                        <option value="read" {{ request('read') === 'read' ? 'selected' : '' }}>Read</option>
                    </select>
                </div>

                <!-- Severity Filter -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Severity</label>
                    <select name="severity" class="input-iot w-full">
                        <option value="">-- Semua --</option>
                        <option value="critical" {{ request('severity') === 'critical' ? 'selected' : '' }}>Critical</option>
                        <option value="high" {{ request('severity') === 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('severity') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('severity') === 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary flex-1">Filter</button>
                    <a href="{{ route('alerts.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Alert List -->
        <div class="relative">
            <div id="alertsSkeleton" class="absolute inset-0 flex items-center justify-center">
                @include('components.skeleton', ['width' => 'w-11/12', 'height' => 'h-40', 'rounded' => 'rounded-lg'])
            </div>
            <div class="space-y-3 overflow-x-auto iot-fade iot-hidden" id="alertsListWrap">
            @forelse($alerts as $alert)
                <div class="glass-card p-4 hover:shadow-glow-red transition-all group stagger-item" style="--i: {{ $loop->index }}">
                    <div class="flex items-start justify-between gap-4">
                        <!-- Alert Info -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="{{ $alert->severityBadgeClass() }} px-3 py-1 rounded-full text-xs font-semibold uppercase">
                                    {{ $alert->alert_level }}
                                </span>
                                @if(!$alert->is_read)
                                    <span class="bg-blue-500/20 text-blue-400 px-2 py-0.5 rounded text-xs font-medium">Unread</span>
                                @endif
                                @if($alert->is_resolved)
                                    <span class="bg-green-500/20 text-green-400 px-2 py-0.5 rounded text-xs font-medium">Resolved</span>
                                @endif
                            </div>
                            
                            <h3 class="text-white font-semibold mb-1">{{ $alert->message }}</h3>
                            <p class="text-sm text-white/60">
                                <span class="font-mono">{{ $alert->sensor->sensor_name }}</span>
                                • {{ $alert->created_at->diffForHumans() }}
                            </p>
                            
                            @if($alert->resolved_by)
                                <p class="text-xs text-white/40 mt-1">
                                    Resolved by {{ $alert->resolvedBy->name }} • {{ $alert->resolved_at->format('d/m/Y H:i') }}
                                </p>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-wrap gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                            @if(!$alert->is_read)
                                <button @click="markAsRead({{ $alert->id }})" class="p-2 rounded-lg hover:bg-blue-500/20 text-blue-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </button>
                            @endif

                            @if(!$alert->is_resolved && Auth::user()->isOperator())
                                <form action="{{ route('alerts.resolve', $alert->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg hover:bg-green-500/20 text-green-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                </form>
                            @elseif($alert->is_resolved && Auth::user()->isOperator())
                                <form action="{{ route('alerts.reopen', $alert->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg hover:bg-yellow-500/20 text-yellow-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </button>
                                </form>
                            @endif

                            @if(Auth::user()->isAdmin())
                                <form action="{{ route('alerts.destroy', $alert->id) }}" method="POST" onsubmit="return confirm('Hapus alert ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg hover:bg-red-500/20 text-red-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="glass-card p-12 text-center text-white/30">
                    <p class="text-lg">Tidak ada alert.</p>
                </div>
            @endforelse
            </div>
        </div>

        <!-- Pagination -->
        @if($alerts->hasPages())
            <div class="mt-6">
                {{ $alerts->links() }}
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const sk = document.getElementById('alertsSkeleton');
            const wrap = document.getElementById('alertsListWrap');
            if (wrap) {
                requestAnimationFrame(() => {
                    wrap.classList.remove('iot-hidden');
                    if (sk) { sk.classList.add('iot-hidden'); setTimeout(()=> sk.remove(), 420); }
                });
            }
        });

        function markAsRead(alertId) {
            fetch(`/alerts/${alertId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Content-Type': 'application/json'
                }
            }).then(() => {
                location.reload();
            });
        }
    </script>
</x-app-layout>
