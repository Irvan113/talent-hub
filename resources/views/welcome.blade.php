<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" :class="{ 'dark': darkMode }" x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>University Talent Hub - Gamified Campus Ecosystem</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <!-- Styles & Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="antialiased bg-slate-50 dark:bg-[#1e1f22] text-slate-800 dark:text-slate-50 font-sans min-h-screen relative overflow-x-hidden">
        
        <!-- Ambient Blur Background Spheres -->
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-indigo-500/10 rounded-full blur-[130px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[600px] h-[600px] bg-purple-500/10 rounded-full blur-[160px] pointer-events-none"></div>

        <div class="relative z-10 min-h-screen flex flex-col justify-between max-w-7xl mx-auto px-6 sm:px-8">
            <!-- Header / Navbar -->
            <header class="flex justify-between items-center py-6 border-b border-slate-200 dark:border-white/10">
                <div class="flex items-center gap-3 font-extrabold text-xl text-[#1e255e] dark:text-white">
                    <span class="p-2 bg-indigo-500/20 text-indigo-400 rounded-xl">🎓</span>
                    University Talent Hub
                </div>
                
                @if (Route::has('login'))
                    <nav class="flex gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-sm font-semibold text-[#1e255e] dark:text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-all shadow-md shadow-indigo-600/20">
                                Masuk Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-white transition-colors">
                                Log In
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors shadow-sm">
                                    Register
                                </a>
                            @endif
                        @endauth
                        
                        <button @click="darkMode = !darkMode" class="p-2 w-9 h-9 flex items-center justify-center rounded-xl bg-slate-200 dark:bg-[#2b2d31] hover:bg-slate-300 dark:hover:bg-slate-700 transition-colors ml-2 border border-slate-300 dark:border-white/10 text-sm">
                            <span x-show="!darkMode">🌙</span>
                            <span x-show="darkMode" x-cloak>☀️</span>
                        </button>
                    </nav>
                @endif
        </header>

            <!-- Hero Section -->
            <main class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center py-16">
                <div class="space-y-6">
                    <h1 class="text-4xl sm:text-6xl font-black text-[#1e255e] dark:text-white leading-tight">
                        Ekosistem Talenta<br>
                        <span class="text-gradient-primary">Berbasis Gamifikasi</span>
                    </h1>
                    <p class="text-slate-500 dark:text-slate-300 text-base sm:text-lg leading-relaxed max-w-lg">
                        University Talent Hub membantu perguruan tinggi memetakan, memverifikasi, dan mempertemukan keahlian mahasiswa dengan peluang riset, proyek, serta lowongan kampus secara interaktif dan seru.
                    </p>
                    
                    <div class="flex flex-wrap gap-4 pt-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-3.5 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-500/20 transition-all hover-lift">
                                Buka Panel Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-3.5 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-500/20 transition-all hover-lift">
                                Mulai Sekarang (Log In)
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Right Visual: Cards Grid representing Ecosystem Features -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 relative">
                    <!-- Stat Card 1 -->
                    <div class="p-6 glass-card rounded-2xl bg-white dark:bg-[#2b2d31] border border-slate-100 dark:border-white/10 shadow-sm hover-lift transition-all-300">
                        <div class="text-3xl mb-3">🏆</div>
                        <h3 class="font-bold text-base text-[#1e255e] dark:text-white">Gamifikasi Poin</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-300 mt-2 leading-relaxed">
                            Setiap unggahan sertifikat & portofolio dinilai poin berdasarkan skala kompetensi untuk diklaim dengan hadiah.
                        </p>
                    </div>

                    <!-- Stat Card 2 -->
                    <div class="p-6 glass-card rounded-2xl bg-white dark:bg-[#2b2d31] border border-slate-100 dark:border-white/10 shadow-sm hover-lift transition-all-300">
                        <div class="text-3xl mb-3">✨</div>
                        <h3 class="font-bold text-base text-[#1e255e] dark:text-white">Rekomendasi AI</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-300 mt-2 leading-relaxed">
                            Gemini AI menganalisis skill Anda untuk memberikan saran loker proyek dan skill gap yang harus dipelajari.
                        </p>
                    </div>

                    <!-- Stat Card 3 -->
                    <div class="p-6 glass-card rounded-2xl bg-white dark:bg-[#2b2d31] border border-slate-100 dark:border-white/10 shadow-sm hover-lift transition-all-300">
                        <div class="text-3xl mb-3">🏅</div>
                        <h3 class="font-bold text-base text-[#1e255e] dark:text-white">Leaderboard</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-300 mt-2 leading-relaxed">
                            Bersaing secara sehat dengan seluruh mahasiswa kampus untuk menduduki peringkat talenta teraktif.
                        </p>
                    </div>

                    <!-- Stat Card 4 -->
                    <div class="p-6 glass-card rounded-2xl bg-white dark:bg-[#2b2d31] border border-slate-100 dark:border-white/10 shadow-sm hover-lift transition-all-300">
                        <div class="text-3xl mb-3">💼</div>
                        <h3 class="font-bold text-base text-[#1e255e] dark:text-white">Portal Loker</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-300 mt-2 leading-relaxed">
                            Hubungkan talenta mahasiswa yang sudah terverifikasi dengan berbagai peluang kolaborasi di universitas.
                        </p>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="py-12 border-t border-slate-200 dark:border-white/10 text-center text-xs text-slate-500 dark:text-slate-300">
                <p>&copy; 2026 University Talent Hub. Dikembangkan menggunakan Laravel 12 & Livewire.</p>
            </footer>
        </div>
        @livewireScripts
    </body>
</html>
