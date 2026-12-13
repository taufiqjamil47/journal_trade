@extends('Layouts.auth')
@section('title', 'Login - ' . config('app.name', 'Journal Trade'))
@section('content')
    <div class="flex min-h-screen">
        <!-- Left Side: Astronaut Image & Trading Narrative -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-slate-950">
            <!-- Background Image (Astronaut) -->
            <img src="{{ asset('images/astronaut.png') }}" alt="Astronaut Trading"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-90">

            <!-- Gradient Overlay untuk Keterbacaan Teks -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-slate-900/30"></div>

            <!-- Vignette Effect -->
            <div class="absolute inset-0 pointer-events-none z-10"
                style="background: radial-gradient(ellipse at center, transparent 70%, rgba(0,0,0,0.7) 100%);">
            </div>

            <!-- Content Area -->
            <div class="relative z-20 w-full flex flex-col justify-between p-8 lg:p-12">
                <!-- Main Narrative (Tengah) -->
                <div class="flex-1 flex flex-col justify-center max-w-lg">
                    <!-- Header Narasi -->
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-white leading-tight mb-6 drop-shadow-lg">
                        Ubah data masa lalu menjadi <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">mesin profit
                            masa depan.</span>
                    </h2>

                    <!-- Content Narasi -->
                    <p class="text-slate-300 text-base lg:text-lg leading-relaxed mb-8 drop-shadow-md">
                        Trader amatir mengandalkan keberuntungan. Trader elit mengandalkan data yang teruji.
                        Masuk ke arena, uji ribuan skenario pasar dalam hitungan detik, dan bangun rasa percaya diri
                        yang tidak bisa digoyahkan oleh badai market apa pun.
                    </p>

                    <!-- Forex Pairs Ticker (Mini) -->
                    {{-- <div class="grid grid-cols-2 gap-3">
                        <div
                            class="bg-white/5 backdrop-blur-md rounded-xl p-3 border border-white/10 hover:bg-white/10 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <span class="text-white/90 text-sm font-mono font-bold">GBPUSD</span>
                                <span class="text-green-400 text-sm font-mono">1.2645</span>
                            </div>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-white/40 text-[10px]">+0.23%</span>
                                <span class="text-green-400 text-[10px]">▲</span>
                            </div>
                        </div>
                        <div
                            class="bg-white/5 backdrop-blur-md rounded-xl p-3 border border-white/10 hover:bg-white/10 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <span class="text-white/90 text-sm font-mono font-bold">XAUUSD</span>
                                <span class="text-green-400 text-sm font-mono">2,035.80</span>
                            </div>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-white/40 text-[10px]">+0.85%</span>
                                <span class="text-green-400 text-[10px]">▲</span>
                            </div>
                        </div>
                        <div
                            class="bg-white/5 backdrop-blur-md rounded-xl p-3 border border-white/10 hover:bg-white/10 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <span class="text-white/90 text-sm font-mono font-bold">EURUSD</span>
                                <span class="text-red-400 text-sm font-mono">1.0852</span>
                            </div>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-white/40 text-[10px]">-0.12%</span>
                                <span class="text-red-400 text-[10px]">▼</span>
                            </div>
                        </div>
                        <div
                            class="bg-white/5 backdrop-blur-md rounded-xl p-3 border border-white/10 hover:bg-white/10 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <span class="text-white/90 text-sm font-mono font-bold">BTCUSD</span>
                                <span class="text-green-400 text-sm font-mono">43,245</span>
                            </div>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-white/40 text-[10px]">+2.34%</span>
                                <span class="text-green-400 text-[10px]">▲</span>
                            </div>
                        </div>
                    </div> --}}
                </div>

                <!-- Bottom Info -->
                <div class="flex items-center justify-between text-white/40 text-xs font-mono mt-4">
                    <span>© {{ date('Y') }} {{ config('app.name', 'Journal Trade') }}</span>
                    <span class="flex items-center space-x-4">
                        <span>● Data Driven</span>
                        <span>Volume: 1,234</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="flex-1 flex items-center justify-center py-6 px-4 sm:px-6 lg:px-8 bg-white">
            <div class="max-w-md w-full space-y-8">
                <!-- Header dengan efek gradien -->
                <div class="text-center">
                    <div
                        class="mx-auto h-16 w-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg transform rotate-3 hover:rotate-0 transition-transform duration-300">
                        <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 20v-6M12 20v-9M18 20V9" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 20h18" />
                        </svg>
                    </div>
                    <h2
                        class="text-4xl font-extrabold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">
                        {{ config('app.name', 'Journal Trade') }}
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">Manage your trades, master your edge.</p>
                </div>

                <!-- Form dengan efek glassmorphism -->
                <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-6">
                    @csrf

                    <!-- Email Field dengan ikon -->
                    <div class="space-y-1">
                        <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Email</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                autofocus
                                class="block w-full pl-10 pr-3 py-3 border-2 rounded-xl shadow-sm transition-all duration-200
                            focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                            @error('email') border-red-500 bg-red-50 @else border-gray-300 hover:border-gray-400 @enderror"
                                placeholder="nama@perusahaan.com">
                        </div>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password Field dengan ikon dan toggle visibility -->
                    <div class="space-y-1">
                        <label for="password" class="block text-sm font-semibold text-gray-700">Kata Sandi</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input type="password" id="password" name="password" required
                                class="block w-full pl-10 pr-10 py-3 border-2 rounded-xl shadow-sm transition-all duration-200
                            focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                            @error('password') border-red-500 bg-red-50 @else border-gray-300 hover:border-gray-400 @enderror"
                                placeholder="Masukkan kata sandi Anda">
                            <button type="button" id="togglePassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <svg class="h-5 w-5 text-gray-400 hover:text-gray-600 transition-colors duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2 transition duration-200">
                            <label for="remember"
                                class="ml-2 block text-sm text-gray-700 cursor-pointer hover:text-gray-900 transition-colors">
                                Ingat saya
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="#"
                                class="font-medium text-blue-600 hover:text-blue-500 transition-colors duration-200">
                                Lupa kata sandi?
                            </a>
                        </div>
                    </div>

                    <!-- Submit Button dengan efek hover modern -->
                    <button type="submit"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-300 transform hover:scale-105">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-blue-300 group-hover:text-blue-200 transition-colors duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                        </span>
                        Masuk ke Akun
                    </button>

                    <!-- Divider -->
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">atau</span>
                        </div>
                    </div>
                </form>

                <!-- Register Link dengan animasi -->
                <div class="text-center mt-6">
                    <p class="text-sm text-gray-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                            class="font-semibold text-blue-600 hover:text-blue-500 transition-all duration-200 hover:underline decoration-2 underline-offset-2">
                            Daftar Sekarang
                            <svg class="inline-block h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Toggle password visibility
            document.getElementById('togglePassword')?.addEventListener('click', function() {
                const passwordInput = document.getElementById('password');
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // Change icon
                const eyeIcon = this.querySelector('svg');
                if (type === 'text') {
                    eyeIcon.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    `;
                } else {
                    eyeIcon.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    `;
                }
            });
        </script>
    @endpush
@endsection
