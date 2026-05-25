<div class="relative" x-data="{ 
    open: false, 
    count: {{ $unreadAlertsCount ?? 0 }},
    alerts: @json($recentAlerts ?? []) 
}">
    
    <!-- Tombol Bell -->
    <button @click="open = !open" class="relative p-2 text-white/60 hover:text-white transition-colors focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
        </svg>
        
        <!-- Badge Merah (Pulse Animation) -->
        <span x-show="count > 0" 
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="scale-0"
              x-transition:enter-end="scale-100"
              class="absolute top-1 right-1 w-3 h-3 bg-red-500 rounded-full animate-pulse shadow-[0_0_10px_#ef4444]"></span>
    </button>

    <!-- Dropdown Panel -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.away="open = false"
         class="absolute right-0 mt-2 w-80 glass-card border border-white/10 rounded-xl shadow-2xl overflow-hidden z-50">
        
        <div class="p-4 border-b border-white/5 flex justify-between items-center">
            <h3 class="text-white font-bold">Notifications</h3>
            <span class="text-xs text-iot-red-400 font-bold" x-text="count + ' Unread'"></span>
        </div>

        <div class="max-h-64 overflow-y-auto">
            <template x-for="alert in alerts" :key="alert.id">
                <div class="p-3 border-b border-white/5 hover:bg-white/5 transition-colors flex gap-3 items-start"
                     :class="!alert.is_read ? 'bg-red-500/5' : ''">
                    
                    <!-- Icon Alert -->
                    <div class="mt-1 flex-shrink-0">
                        <svg class="w-5 h-5 text-iot-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <p class="text-sm text-white/90" x-text="alert.message"></p>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xs text-white/40" x-text="alert.created_at"></span>
                            <button @click="
                                count--; 
                                alert.is_read = true;
                                // Update UI jika count jadi 0
                                if(count <= 0) count = 0;
                            " 
                            class="text-xs text-blue-400 hover:text-blue-300">Mark Read</button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Empty State -->
            <div x-show="alerts.length === 0" class="p-6 text-center text-white/30">
                <p>No new notifications</p>
            </div>
        </div>

        <div class="p-2 border-t border-white/5 text-center">
            <a href="{{ route('alerts.index') }}" class="text-xs text-white/60 hover:text-white transition-colors">View All Alerts</a>
        </div>
    </div>
</div>