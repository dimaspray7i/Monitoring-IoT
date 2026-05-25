<x-app-layout>
    <div class="animate-fade-in space-y-6">
        
        <!-- Header Dashboard -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white">Dashboard Overview</h1>
                <p class="text-white/50 mt-1">Pantau status perangkat IoT Anda secara real-time.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-4 py-2 rounded-full bg-green-500/10 text-green-400 border border-green-500/20 text-sm font-medium flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    System Online
                </span>
            </div>
        </div>

        <!-- Stats Cards Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <div class="glass-card p-6 hover:shadow-glow-red transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-blue-500/10 text-blue-400 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                    </div>
                    <span class="text-green-400 text-xs font-bold bg-green-500/10 px-2 py-1 rounded-full">+2</span>
                </div>
                <h3 class="text-white/60 text-sm font-medium">Total Devices</h3>
                <p class="text-3xl font-bold text-white mt-1">{{$totalDevices}}</p>
            </div>

            <!-- Card 2 -->
            <div class="glass-card p-6 hover:shadow-glow-red transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-green-500/10 text-green-400 group-hover:bg-green-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                </div>
                <h3 class="text-white/60 text-sm font-medium">Online Devices</h3>
                <p class="text-3xl font-bold text-white mt-1">{{ $onlineDevices }}</p>
            </div>

            <!-- Card 3 -->
            <div class="glass-card p-6 hover:shadow-glow-red transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-red-500/10 text-red-400 group-hover:bg-red-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <span class="text-red-400 text-xs font-bold bg-red-500/10 px-2 py-1 rounded-full animate-pulse">Action</span>
                </div>
                <h3 class="text-white/60 text-sm font-medium">Active Alerts</h3>
                <p class="text-3xl font-bold text-white mt-1">{{ $activeAlerts }}</p>
            </div>

            <!-- Card 4 -->
            <div class="glass-card p-6 hover:shadow-glow-red transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-yellow-500/10 text-yellow-400 group-hover:bg-yellow-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                </div>
                <h3 class="text-white/60 text-sm font-medium">Power Usage</h3>
                <p class="text-3xl font-bold text-white mt-1">4.8 <span class="text-lg text-white/50">kW</span></p>
            </div>
        </div>

        <!-- Main Content Grid: Chart + Sensor Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Real-time Chart (Takes 2/3 width) -->
            <div class="glass-card p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white">Sensor Monitoring Real-time</h2>
                    <div class="flex gap-2">
                        <span class="w-3 h-3 rounded-full bg-red-500"></span>
                        <span class="text-xs text-white/50">Temp</span>
                        <span class="w-3 h-3 rounded-full bg-blue-500 ml-2"></span>
                        <span class="text-xs text-white/50">Humidity</span>
                    </div>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="sensorChart"></canvas>
                </div>
            </div>

            <!-- Sensor Status Cards (Takes 1/3 width) -->
            <div class="space-y-4">
                <h2 class="text-xl font-bold text-white mb-2">Live Sensors</h2>
                
                @foreach($sensors as $sensor)
                <div class="glass-card p-4 flex items-center justify-between hover:bg-white/10 transition-all cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center 
                            {{ $sensor->status == 'warning' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-iot-red-500/20 text-iot-red-400' }}">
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
                            <p class="text-xs text-white/50">{{ $sensor->type }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-bold text-white">{{ $sensor->value }} <span class="text-xs text-white/50">{{ $sensor->unit }}</span></p>
                    </div>
                </div>
                @endforeach

            </div>
        </div>

        <!-- Bottom Section: Relay Control & Activity Log -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Relay Control -->
            <div class="glass-card p-6">
                <h2 class="text-xl font-bold text-white mb-4">Quick Relay Control</h2>
                <div class="grid grid-cols-2 gap-4">
                    <!-- Relay 1 -->
                    <div class="bg-white/5 rounded-xl p-4 flex flex-col items-center justify-center gap-2 border border-white/5 hover:border-iot-red-500/30 transition-all">
                        <div class="w-12 h-12 rounded-full bg-green-500/20 text-green-400 flex items-center justify-center mb-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-sm font-medium text-white">Lampu Utama</span>
                        <span class="text-xs text-green-400 bg-green-500/10 px-2 py-0.5 rounded">ON</span>
                    </div>
                    <!-- Relay 2 -->
                    <div class="bg-white/5 rounded-xl p-4 flex flex-col items-center justify-center gap-2 border border-white/5 hover:border-iot-red-500/30 transition-all">
                        <div class="w-12 h-12 rounded-full bg-red-500/20 text-red-400 flex items-center justify-center mb-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        </div>
                        <span class="text-sm font-medium text-white">Kipas Exhaust</span>
                        <span class="text-xs text-red-400 bg-red-500/10 px-2 py-0.5 rounded">OFF</span>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-white">Recent Activity</h2>
                    <a href="#" class="text-xs text-iot-red-400 hover:text-iot-red-300">View All</a>
                </div>
                <div class="space-y-3">
                    @foreach($recentActivities as $log)
                    <div class="flex items-center gap-3 text-sm">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center 
                            {{ $log['type'] == 'alert' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-white/10 text-white' }}">
                            @if($log['type'] == 'login')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            @elseif($log['type'] == 'alert')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="text-white font-medium">{{ $log['activity'] }}</p>
                            <p class="text-xs text-white/40">by {{ $log['user'] }}</p>
                        </div>
                        <span class="text-xs text-white/30">{{ $log['time'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- Script for Chart.js -->
    <script>
        const ctx = document.getElementById('sensorChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(220, 38, 38, 0.5)'); // Red
        gradient.addColorStop(1, 'rgba(220, 38, 38, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['10:00', '10:05', '10:10', '10:15', '10:20', '10:25', '10:30'],
                datasets: [{
                    label: 'Temperature',
                    data: [28, 29, 28.5, 30, 32.5, 31, 32],
                    borderColor: '#ef4444',
                    backgroundColor: gradient,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ef4444'
                },
                {
                    label: 'Humidity',
                    data: [60, 62, 61, 65, 65.2, 64, 63],
                    borderColor: '#3b82f6',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0.4,
                    borderDash: [5, 5],
                    pointBackgroundColor: '#3b82f6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { 
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.5)' }
                    },
                    y: { 
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.5)' }
                    }
                }
            }
        });
    </script>
</x-app-layout>