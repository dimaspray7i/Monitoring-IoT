<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Main Container -->
    <div class="min-h-screen flex items-center justify-center p-6 bg-iot-darker relative overflow-hidden">
        
        <!-- Background Elements (Decoration) -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -left-40 w-96 h-96 bg-iot-red-600/20 rounded-full blur-[100px]"></div>
            <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-iot-burgundy-600/20 rounded-full blur-[100px]"></div>
        </div>

        <!-- Glass Card -->
        <div class="glass-card w-full max-w-md p-8 z-10 animate-fade-in border-t border-l border-white/10">
            
            <!-- Header / Logo -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-tr from-iot-red-600 to-iot-burgundy-600 shadow-glow-red mb-4">
                    <!-- Icon IoT (Heroicons) -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-white tracking-wide">
                    IoT <span class="text-gradient">Dashboard</span>
                </h2>
                <p class="text-white/50 text-sm mt-2">Masuk untuk memantau perangkat Anda</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-white/70 mb-2">Email Address</label>
                    <input id="email" class="input-iot @error('email') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror" 
                           type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                           placeholder="name@company.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-xs" />
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-medium text-white/70">Password</label>
                        
                        @if (Route::has('password.request'))
                            <a class="text-xs text-iot-red-400 hover:text-iot-red-300 transition-colors" href="{{ route('password.request') }}">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <input id="password" class="input-iot @error('password') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror"
                           type="password" name="password" required autocomplete="current-password" 
                           placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-xs" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center mb-6">
                    <input id="remember_me" type="checkbox" class="rounded bg-white/5 border-white/20 text-iot-red-600 focus:ring-iot-red-500/20 focus:ring-offset-0" name="remember">
                    <label for="remember_me" class="ml-2 text-sm text-white/60 select-none">
                        Ingat saya
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary w-full flex items-center justify-center gap-2">
                    <span>Login Sekarang</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <!-- Footer Link -->
            <div class="mt-6 text-center text-sm text-white/50">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-iot-red-400 hover:text-iot-red-300 font-medium transition-colors">
                    Daftar disini
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>