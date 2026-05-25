<x-app-layout>
    <div class="animate-fade-in">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Activity Logs</h1>
            <p class="text-white/50 mt-1">Riwayat aktivitas sistem</p>
        </div>

        <!-- Filters -->
        <div class="glass-card p-4 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Activity Type Filter -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Activity Type</label>
                    <select name="activity" class="input-iot w-full">
                        <option value="">-- All Types --</option>
                        <option value="login" {{ request('activity') === 'login' ? 'selected' : '' }}>Login</option>
                        <option value="logout" {{ request('activity') === 'logout' ? 'selected' : '' }}>Logout</option>
                        <option value="control_relay" {{ request('activity') === 'control_relay' ? 'selected' : '' }}>Control Relay</option>
                        <option value="add_device" {{ request('activity') === 'add_device' ? 'selected' : '' }}>Add Device</option>
                        <option value="update_device" {{ request('activity') === 'update_device' ? 'selected' : '' }}>Update Device</option>
                        <option value="delete_device" {{ request('activity') === 'delete_device' ? 'selected' : '' }}>Delete Device</option>
                        <option value="resolve_alert" {{ request('activity') === 'resolve_alert' ? 'selected' : '' }}>Resolve Alert</option>
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="input-iot w-full">
                </div>

                <!-- Date To -->
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="input-iot w-full">
                </div>

                <!-- Actions -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary flex-1">Filter</button>
                    <a href="{{ route('activity-logs.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Activity Timeline -->
        <div class="relative">
            <div id="activitySkeleton" class="absolute inset-0 flex items-center justify-center">
                @include('components.skeleton', ['width' => 'w-11/12', 'height' => 'h-40', 'rounded' => 'rounded-lg'])
            </div>
            <div class="space-y-3 overflow-x-auto iot-fade iot-hidden" id="activityListWrap">
            @forelse($logs as $log)
                <div class="glass-card p-4 border-l-4 stagger-item" style="--i: {{ $loop->index }}" :style="{ borderLeftColor: '{{ getActivityColor($log->activity) }}' }}">
                    <div class="flex items-start gap-4">
                        <!-- Icon -->
                        <div class="text-2xl flex-shrink-0">
                            {!! $log->activityIcon() !!}
                        </div>

                        <!-- Content -->
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-white font-semibold">{{ ucfirst(str_replace('_', ' ', $log->activity)) }}</h3>
                                <span class="text-xs text-white/40">{{ $log->activity_time->format('d/m/Y H:i:s') }}</span>
                            </div>
                            
                            <p class="text-white/70 text-sm">{{ $log->description }}</p>
                            
                            <div class="flex items-center gap-4 mt-2 text-xs text-white/50">
                                <span>User: {{ $log->user->name }}</span>
                                <span>IP: {{ $log->ip_address }}</span>
                            </div>

                            @if($log->metadata)
                                <details class="mt-2 text-xs">
                                    <summary class="cursor-pointer text-blue-400 hover:text-blue-300">View Details</summary>
                                    <pre class="mt-2 p-2 bg-white/5 rounded text-white/60 overflow-auto max-h-40">{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
                                </details>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="glass-card p-12 text-center text-white/30">
                    <p class="text-lg">No activity logs found.</p>
                </div>
            @endforelse
            </div>
        </div>

        <!-- Pagination -->
        @if($logs->hasPages())
            <div class="mt-6">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const sk = document.getElementById('activitySkeleton');
            const wrap = document.getElementById('activityListWrap');
            if (wrap) {
                requestAnimationFrame(() => {
                    wrap.classList.remove('iot-hidden');
                    if (sk) { sk.classList.add('iot-hidden'); setTimeout(()=> sk.remove(), 420); }
                });
            }
        });

        function getActivityColor(activity) {
            const colors = {
                'login': '#4ade80',
                'logout': '#808080',
                'control_relay': '#60a5fa',
                'update_device': '#fbbf24',
                'add_device': '#06b6d4',
                'delete_device': '#f87171',
                'resolve_alert': '#34d399'
            };
            return colors[activity] || '#ffffff';
        }
    </script>
</x-app-layout>
