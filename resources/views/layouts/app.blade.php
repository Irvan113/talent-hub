<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

                <!-- Theme Script to prevent FOUC and handle Livewire navigate -->
        <script>
            function applyTheme() {
                if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
            applyTheme();
            document.addEventListener('livewire:navigated', applyTheme);
            
            // Global function to toggle theme
            window.toggleTheme = function() {
                const isDark = document.documentElement.classList.contains('dark');
                if (isDark) {
                    localStorage.setItem('theme', 'light');
                    document.documentElement.classList.remove('dark');
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: 'light' }));
                } else {
                    localStorage.setItem('theme', 'dark');
                    document.documentElement.classList.add('dark');
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: 'dark' }));
                }
            }
        </script>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body class="font-sans antialiased bg-slate-50 dark:bg-[#313338] text-slate-800 dark:text-slate-200 transition-colors duration-300">
        <!-- Main Layout Grid -->
        <div x-data="{ sidebarOpen: false }" class="flex min-h-screen relative">
            
            <!-- Mobile Sidebar Overlay -->
            <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-[#313338]/70 backdrop-blur-sm z-40 md:hidden" @click="sidebarOpen = false" style="display: none;"></div>

            <!-- Left Sidebar Navigation Component -->
            <livewire:layout.navigation />

            <!-- Right Content Area -->
            <div class="flex-1 flex flex-col min-h-screen overflow-y-auto p-4 md:p-8 w-full max-w-full">
                <!-- Mobile top bar -->
                <div class="flex md:hidden items-center justify-between bg-white px-6 py-4 rounded-2xl shadow-sm border border-slate-100 mb-6 relative z-10">
                    <div class="flex items-center gap-2 font-bold text-lg text-slate-800">
                        <span class="p-2 bg-indigo-500/10 text-indigo-600 rounded-xl">🎓</span>
                        Talent Hub
                    </div>
                    <button @click="sidebarOpen = true" class="p-2.5 bg-slate-50 text-slate-600 rounded-xl hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </div>

                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
        
        <script>
            document.addEventListener('swal', function (e) {
                const data = e.detail[0];
                Swal.fire({
                    title: data.title,
                    icon: data.icon,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            });
        </script>
    </body>
</html>
