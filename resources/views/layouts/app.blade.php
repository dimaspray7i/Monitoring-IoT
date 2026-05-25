<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IoT Monitoring') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Scripts / Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        /* Custom scrollbar for desktop */
        body::-webkit-scrollbar { width: 10px; height: 10px; }
        body::-webkit-scrollbar-track { background: transparent; }
        body::-webkit-scrollbar-thumb { background-color: rgba(255,255,255,0.06); border-radius: 10px; border: 2px solid transparent; background-clip: padding-box; }
        body::-webkit-scrollbar-thumb:hover { background-color: rgba(255,255,255,0.12); }
        /* UI polish: simple fade utilities for skeletons and reveals */
        .iot-fade { transition: opacity .36s ease; }
        .iot-hidden { opacity: 0 !important; }
        .iot-visible { opacity: 1 !important; }
        @media (prefers-reduced-motion: reduce) {
            .iot-fade { transition: none; }
        }
        /* Staggered list entrance */
        .stagger-list .stagger-item { opacity: 0; transform: translateY(8px); transition: opacity .36s ease, transform .36s ease; transition-delay: calc(var(--i,0) * 40ms); }
        .stagger-list.show .stagger-item { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .stagger-list .stagger-item { transition: none; }
        }
    </style>
    <script>
        (function() {
            try {
                const pref = localStorage.getItem('iot_dark_mode');
                if (pref === 'light') document.documentElement.classList.remove('dark');
                else if (pref === 'dark') document.documentElement.classList.add('dark');
            } catch(e) {
                // ignore
            }
        })();
    </script>
</head>
<body class="font-sans antialiased bg-iot-darker text-white">

    <div class="min-h-screen flex" x-data="{ sidebarOpen: window.innerWidth >= 1024 }" x-init="() => { window.addEventListener('resize', () => { sidebarOpen = window.innerWidth >= 1024 }) }">
        
        <!-- ================= SIDEBAR ================= -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-iot-dark/95 backdrop-blur-xl border-r border-white/5 transition-transform duration-300 ease-in-out transform lg:translate-x-0 lg:static lg:inset-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <!-- Logo -->
            <div class="h-20 flex items-center justify-center border-b border-white/5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-tr from-iot-red-600 to-iot-burgundy-600 flex items-center justify-center shadow-glow-red">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-xl font-bold tracking-wide text-white">IoT<span class="text-iot-red-500">Hub</span></span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-xl text-white bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-white/70 hover:text-white hover:bg-white/5 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                    <span class="font-medium">Devices</span>
                </a>
                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-white/70 hover:text-white hover:bg-white/5 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span class="font-medium">Sensor Data</span>
                </a>
                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-white/70 hover:text-white hover:bg-white/5 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span class="font-medium">Alerts</span>
                    <span class="ml-auto bg-iot-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">3</span>
                </a>
                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-white/70 hover:text-white hover:bg-white/5 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-medium">History</span>
                </a>
                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-white/70 hover:text-white hover:bg-white/5 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="font-medium">Settings</span>
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="absolute bottom-0 w-full p-4 border-t border-white/5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= MAIN CONTENT ================= -->
        <div class="flex-1 flex flex-col min-h-screen overflow-hidden relative">
            
            <!-- Background Glow Effect -->
            <div class="fixed top-0 right-0 w-1/2 h-1/2 bg-iot-red-600/10 rounded-full blur-[150px] pointer-events-none z-0"></div>
            <div class="fixed bottom-0 left-0 w-1/3 h-1/3 bg-iot-burgundy-600/10 rounded-full blur-[120px] pointer-events-none z-0"></div>

            <!-- Topbar -->
            <header class="h-20 glass-card border-b-0 border-l-0 border-r-0 rounded-none flex items-center justify-between px-4 lg:px-8 z-10">
                
                <!-- Mobile Menu Button -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-white/70 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <!-- Search -->
                <div class="hidden md:flex items-center w-96">
                    <div class="relative w-full">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-5 h-5 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" class="w-full bg-white/5 border border-white/10 text-white rounded-full py-2 pl-10 pr-4 focus:outline-none focus:border-iot-red-500 focus:ring-1 focus:ring-iot-red-500 placeholder-white/30 transition-all" placeholder="Search devices, sensors...">
                    </div>
                </div>

                <!-- Right Side Actions -->
                <div class="flex items-center gap-6">
                    <!-- Dark Mode Toggle -->
                    <button id="themeToggle" class="text-white/60 hover:text-white" title="Toggle theme" onclick="(function(){
                        const html = document.documentElement;
                        const isDark = html.classList.toggle('dark');
                        try { localStorage.setItem('iot_dark_mode', isDark ? 'dark' : 'light'); } catch(e){}
                    })()">
                        <svg id="themeIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path id="themePath" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-9h-1M4.34 12h-1M18.36 5.64l-.7.7M6.34 17.66l-.7.7M18.36 18.36l-.7-.7M6.34 6.34l-.7-.7M12 7a5 5 0 100 10 5 5 0 000-10z"></path></svg>
                    </button>
                    <!-- Notification -->
                    <div class="relative cursor-pointer group">
                        <svg class="w-6 h-6 text-white/60 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-iot-red-500 rounded-full animate-pulse"></span>
                    </div>

                    <!-- Profile -->
                    <div class="flex items-center gap-3 cursor-pointer">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-semibold text-white">{{ Auth::user()->name ?? 'User' }}</p>
                            <p class="text-xs text-white/50">Administrator</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-iot-red-500 to-iot-burgundy-700 flex items-center justify-center text-white font-bold shadow-lg ring-2 ring-white/10">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6 lg:p-8 z-10">
                {{ $slot }}
            </main>

        </div>
    </div>

</body>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        document.querySelectorAll('.stagger-list').forEach(list => {
            const items = Array.from(list.querySelectorAll('.stagger-item'));
            items.forEach((el, i) => el.style.setProperty('--i', i));
            requestAnimationFrame(() => list.classList.add('show'));
        });
    });
</script>
</html>