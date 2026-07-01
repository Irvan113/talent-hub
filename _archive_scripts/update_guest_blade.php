<?php
$file = 'resources/views/layouts/guest.blade.php';
$guest = <<<BLADE
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" :class="{ 'dark': darkMode }" x-init="\$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Talent Hub') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 dark:text-slate-200 antialiased bg-slate-50 dark:bg-slate-950 transition-colors duration-300 relative min-h-screen flex items-center justify-center overflow-x-hidden">
        
        <!-- Dark Mode Toggle (Top Right) -->
        <button @click="darkMode = !darkMode" class="absolute top-6 right-6 p-2 rounded-xl bg-white/50 dark:bg-white/10 hover:bg-white dark:hover:bg-white/20 shadow-sm border border-slate-200 dark:border-slate-800 transition-all z-50">
            <span x-show="!darkMode">🌙</span>
            <span x-show="darkMode" style="display:none">☀️</span>
        </button>

        <!-- Ambient Background -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-500/10 dark:bg-indigo-500/20 rounded-full blur-[130px] pointer-events-none transition-colors duration-300"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-purple-500/10 dark:bg-purple-500/20 rounded-full blur-[160px] pointer-events-none transition-colors duration-300"></div>

        <div class="relative z-10 w-full sm:max-w-md px-8 py-10 bg-white dark:bg-slate-900/80 backdrop-blur-xl shadow-2xl shadow-indigo-500/5 border border-slate-100 dark:border-slate-800 sm:rounded-[2.5rem] mx-4 transition-colors duration-300">
            <div class="flex justify-center mb-8">
                <a href="/" wire:navigate class="flex items-center gap-3 font-extrabold text-2xl tracking-tight text-[#1e255e] dark:text-white transition-transform hover:scale-105">
                    <span class="p-2.5 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 rounded-2xl text-xl">🎓</span>
                    <span>talent hub</span>
                </a>
            </div>

            <!-- Inject styles for Breeze inputs to override the ugly default -->
            <style>
                input[type="email"], input[type="password"], input[type="text"] {
                    border-radius: 0.75rem !important; /* rounded-xl */
                    border-color: #e2e8f0 !important; /* border-slate-200 */
                    padding: 0.75rem 1rem !important;
                    background-color: #f8fafc !important; /* bg-slate-50 */
                    box-shadow: none !important;
                    transition: all 0.3s ease;
                }
                .dark input[type="email"], .dark input[type="password"], .dark input[type="text"] {
                    border-color: #334155 !important; /* border-slate-700 */
                    background-color: #0f172a !important; /* bg-slate-900 */
                    color: white !important;
                }
                input[type="email"]:focus, input[type="password"]:focus, input[type="text"]:focus {
                    border-color: #4f46e5 !important; /* indigo-600 */
                    box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2) !important;
                }
                label {
                    font-size: 0.75rem !important; /* text-xs */
                    font-weight: 700 !important; /* font-bold */
                    color: #94a3b8 !important; /* text-slate-400 */
                    text-transform: uppercase !important;
                    letter-spacing: 0.05em !important;
                    margin-bottom: 0.5rem !important;
                }
            </style>

            {{ \$slot }}
        </div>
    </body>
</html>
BLADE;
file_put_contents($file, $guest);
echo "Guest blade updated for Dark Mode and better UI";
