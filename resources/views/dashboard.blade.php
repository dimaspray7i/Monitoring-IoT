<x-app-layout>
    <div class="animate-fade-in space-y-6 pb-10">
        
        <!-- ================= HEADER DASHBOARD ================= -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Dashboard Overview</h1>
                <p class="text-white/50 mt-1 text-sm">Pantau status perangkat IoT Anda secara real-time.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-4 py-2 rounded-full bg-green-500/10 border border-green-500/20 flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    <span class="text-green-400 text-xs font-semibold uppercase tracking-wider">System Online</span>
                </div>
            </div>
        </div>

        <!-- ================= STATS CARDS ================= -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Devices -->
            <div class="glass-card p-6 hover:shadow-glow-red transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-colors"></div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-xl bg-blue-500/10 text-blue-400 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                    </div>
                    <span class="text-green-400 text-xs font-bold bg-green-500/10 px-2 py-1 rounded-full border border-green-500/20">+2 New</span>
                </div>
                <h3 class="text-white/60 text-sm font-medium relative z-10">Total Devices</h3>
                <p class="text-3xl font-bold text-white mt-1 relative z-10">{{ $totalDevices }}</p>
            </div>

            <!-- Online Devices -->
            <div class="glass-card p-6 hover:shadow-glow-red transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-green-500/10 rounded-full blur-2xl group-hover:bg-green-500/20 transition-colors"></div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-xl bg-green-500/10 text-green-400 group-hover:bg-green-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                </div>
                <h3 class="text-white/60 text-sm font-medium relative z-10">Online Devices</h3>
                <p class="text-3xl font-bold text-white mt-1 relative z-10">{{ $onlineDevices }}</p>
            </div>

            <!-- Active Alerts -->
            <div class="glass-card p-6 hover:shadow-glow-red transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition-colors"></div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-xl bg-red-500/10 text-red-400 group-hover:bg-red-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    @if($activeAlerts > 0)
                        <span class="text-red-400 text-xs font-bold bg-red-500/10 px-2 py-1 rounded-full border border-red-500/20 animate-pulse">{{ $activeAlerts }} Alert</span>
                    @endif
                </div>
                <h3 class="text-white/60 text-sm font-medium relative z-10">Active Alerts</h3>
                <p class="text-3xl font-bold text-white mt-1 relative z-10">{{ $activeAlerts }}</p>
            </div>

            <!-- Power Usage -->
            <div class="glass-card p-6 hover:shadow-glow-red transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-yellow-500/10 rounded-full blur-2xl group-hover:bg-yellow-500/20 transition-colors"></div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-xl bg-yellow-500/10 text-yellow-400 group-hover:bg-yellow-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                </div>
                <h3 class="text-white/60 text-sm font-medium relative z-10">Power Usage</h3>
                <p class="text-3xl font-bold text-white mt-1 relative z-10">4.8 <span class="text-lg text-white/50 font-normal">kW</span></p>
            </div>
        </div>

        <!-- ================= MAIN CONTENT GRID ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- LARGE CHART SECTION (Spans 2 Columns) -->
            <div class="lg:col-span-2 glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white">Real-time Monitoring</h2>
                    <div class="flex items-center gap-4 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>
                            <span class="text-white/50">Temperature</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                            <span class="text-white/50">Humidity</span>
                        </div>
                    </div>
                </div>
                <div class="relative h-80 w-full">
                    <canvas id="mainChart"></canvas>
                </div>
            </div>

            <!-- LIVE SENSOR LIST (Spans 1 Column) -->
            <div class="space-y-4">
                <h2 class="text-xl font-bold text-white mb-2">Live Sensors</h2>
                
                @foreach($sensors as $sensor)
                <div class="glass-card p-4 flex items-center justify-between hover:bg-white/10 transition-all cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center 
                            {{ $sensor->status == 'warning' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-iot-red-500/20 text-iot-red-400' }} group-hover:scale-110 transition-transform">
                            
                            {{-- Icon Logic --}}
                            @if($sensor->type == 'temperature')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            @elseif($sensor->type == 'humidity')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            @endif
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-white">{{ $sensor->name }}</h4>
                            <p class="text-xs text-white/50 capitalize">{{ $sensor->type }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-bold text-white">{{ $sensor->value }} <span class="text-xs text-white/50">{{ $sensor->unit }}</span></p>
                        <p class="text-[10px] {{ $sensor->status == 'warning' ? 'text-yellow-400' : 'text-green-400' }}">
                            {{ $sensor->status == 'warning' ? 'High Level' : 'Normal' }}
                        </p>
                    </div>
                </div>
                @endforeach

            </div>
        </div>

        <!-- ================= BOTTOM SECTION: RELAY & LOGS ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- RELAY CONTROL PANEL -->
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white">Quick Relay Control</h2>
                    <span class="text-xs text-white/30">Manual Override</span>
                </div>
                
                <div class="grid grid-cols-2 gap-4" x-data="{ relays: [
                    { id: 1, name: 'Lampu Utama', status: true },
                    { id: 2, name: 'Kipas Exhaust', status: false },
                    { id: 3, name: 'Pompa Air', status: false },
                    { id: 4, name: 'AC Server', status: true }
                ]}">
                    
                    @foreach([1, 2, 3, 4] as $index)
                    <div class="bg-white/5 rounded-xl p-4 border border-white/5 hover:border-iot-red-500/30 transition-all flex flex-col items-center justify-center gap-3 relative overflow-hidden group">
                        
                        {{-- Glow Effect when Active --}}
                        <div x-show="relays[{{ $index-1 }}].status" class="absolute inset-0 bg-green-500/5 blur-xl pointer-events-none"></div>

                        <button 
                            @click="relays[{{ $index-1 }}].status = !relays[{{ $index-1 }}].status"
                            class="w-14 h-14 rounded-full flex items-center justify-center transition-all duration-300 shadow-lg"
                            :class="relays[{{ $index-1 }}].status ? 'bg-green-500 text-white shadow-green-500/50' : 'bg-red-500/20 text-red-400 hover:bg-red-500/30'"
                        >
                            {{-- Icon Power --}}
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </button>
                        
                        <div class="text-center z-10">
                            <span class="block text-sm font-medium text-white">Relay {{ $index }}</span>
                            <span 
                                class="text-xs font-bold px-2 py-0.5 rounded mt-1 inline-block transition-colors"
                                :class="relays[{{ $index-1 }}].status ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400'"
                                x-text="relays[{{ $index-1 }}].status ? 'ON' : 'OFF'"
                            ></span>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            <!-- RECENT ACTIVITY LOG -->
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white">Recent Activity</h2>
                    <a href="{{ route('activity-logs.index') }}" class="text-xs text-iot-red-400 hover:text-iot-red-300 font-medium transition-colors">View All Logs &rarr;</a>
                </div>
                
                <div class="space-y-4 relative">
                    {{-- Vertical Line --}}
                    <div class="absolute left-[15px] top-2 bottom-2 w-0.5 bg-white/5"></div>

                    @foreach($recentActivities as $log)
                    <div class="flex items-start gap-4 relative">
                        {{-- Dot Indicator --}}
                        <div class="w-8 h-8 rounded-full flex items-center justify-center z-10 bg-iot-dark border border-white/10 shrink-0
                            {{ $log['type'] == 'alert' ? 'text-yellow-400' : ($log['type'] == 'relay' ? 'text-blue-400' : 'text-white') }}">
                            
                            @if($log['type'] == 'login')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            @elseif($log['type'] == 'alert')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            @endif
                        </div>
                        
                        <div class="flex-1 pt-1">
                            <p class="text-sm text-white font-medium">{{ $log['activity'] }}</p>
                            <div class="flex items-center justify-between mt-1">
                                <p class="text-xs text-white/40">by {{ $log['user'] }}</p>
                                <span class="text-xs text-white/30 font-mono">{{ $log['time'] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- ================= SCRIPTS FOR CHART.JS ================= -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('mainChart').getContext('2d');
            
            // Gradient Merah
            const gradientRed = ctx.createLinearGradient(0, 0, 0, 400);
            gradientRed.addColorStop(0, 'rgba(239, 68, 68, 0.5)');
            gradientRed.addColorStop(1, 'rgba(239, 68, 68, 0.0)');

            // Gradient Biru
            const gradientBlue = ctx.createLinearGradient(0, 0, 0, 400);
            gradientBlue.addColorStop(0, 'rgba(59, 130, 246, 0.5)');
            gradientBlue.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

            // Data Awal
            const initialLabels = Array.from({length: 20}, (_, i) => i);
            const initialDataRed = Array.from({length: 20}, () => Math.floor(Math.random() * (35 - 25) + 25));
            const initialDataBlue = Array.from({length: 20}, () => Math.floor(Math.random() * (80 - 40) + 40));

            const mainChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: initialLabels,
                    datasets: [{
                        label: 'Temperature (°C)',
                        data: initialDataRed,
                        borderColor: '#ef4444',
                        backgroundColor: gradientRed,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0,
                        pointHoverRadius: 4
                    }, {
                        label: 'Humidity (%)',
                        data: initialDataBlue,
                        borderColor: '#3b82f6',
                        backgroundColor: gradientBlue,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0,
                        pointHoverRadius: 4,
                        borderDash: [5, 5]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(15, 15, 15, 0.9)',
                            titleColor: '#fff',
                            bodyColor: '#ccc',
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            padding: 10,
                            displayColors: true,
                        }
                    },
                    scales: {
                        x: { display: false },
                        y: {
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: 'rgba(255, 255, 255, 0.5)' }
                        }
                    },
                    animation: {
                        duration: 1000,
                        easing: 'linear'
                    }
                }
            });

            // Simulasi Real-time Update setiap 2 detik
            setInterval(() => {
                // Hapus data pertama
                mainChart.data.datasets.forEach(dataset => dataset.data.shift());
                
                // Tambah data baru random
                const newTemp = Math.floor(Math.random() * (35 - 25) + 25);
                const newHumid = Math.floor(Math.random() * (80 - 40) + 40);
                
                mainChart.data.datasets[0].data.push(newTemp);
                mainChart.data.datasets[1].data.push(newHumid);
                
                mainChart.update();
            }, 2000);
        });
    </script>
</x-app-layout>