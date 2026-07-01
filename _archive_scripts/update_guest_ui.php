<?php

$guest = <<<BLADE
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
    <body class="font-sans text-slate-800 antialiased bg-slate-50 relative min-h-screen flex items-center justify-center overflow-x-hidden">
        
        <!-- Ambient Background -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-500/10 rounded-full blur-[130px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-purple-500/10 rounded-full blur-[160px] pointer-events-none"></div>

        <div class="relative z-10 w-full sm:max-w-md px-8 py-10 bg-white shadow-xl border border-slate-100 sm:rounded-[2.5rem] mx-4">
            <div class="flex justify-center mb-8">
                <a href="/" wire:navigate class="flex items-center gap-3 font-extrabold text-2xl tracking-tight text-[#1e255e] transition-transform hover:scale-105">
                    <span class="p-2.5 bg-indigo-500/10 text-indigo-600 rounded-2xl text-xl">🎓</span>
                    <span>talent hub</span>
                </a>
            </div>

            {{ \$slot }}
        </div>
    </body>
</html>
BLADE;

file_put_contents('resources/views/layouts/guest.blade.php', $guest);

// Update Auth pages to use Tailwind classes matching the dashboard
// Since Breeze uses standard inputs, we can just let them be, or update components if needed.
// It's mostly enough to update guest layout to change the container.

// Let's also rewrite the welcome page to use a Light theme that matches the dashboard.
$welcome = file_get_contents('resources/views/welcome.blade.php');

// Change html class="dark" to class=""
$welcome = str_replace('class="dark"', '', $welcome);

// Change body bg
$welcome = str_replace('bg-slate-950 text-slate-100', 'bg-slate-50 text-slate-800', $welcome);

// Header text colors
$welcome = str_replace('text-white', 'text-[#1e255e]', $welcome);

// Fix the Log in / Register buttons
$welcome = str_replace('text-slate-300 hover:text-white', 'text-slate-500 hover:text-indigo-600', $welcome);
$welcome = str_replace('bg-slate-900 hover:bg-slate-850 border border-slate-800', 'bg-[#1e255e] hover:bg-indigo-900 text-white shadow-md shadow-[#1e255e]/20 border-none', $welcome);
$welcome = str_replace('text-white bg-indigo-600', 'text-white bg-indigo-600', $welcome); // this is fine

// Main heading
$welcome = str_replace('Ekosistem Talenta<br>', 'Ekosistem Talenta<br>', $welcome);
$welcome = str_replace('text-4xl sm:text-6xl font-black text-white leading-tight', 'text-4xl sm:text-6xl font-black text-[#1e255e] leading-tight', $welcome);

// Text slate 400 to slate 500
$welcome = str_replace('text-slate-400 text-base sm:text-lg', 'text-slate-500 text-base sm:text-lg', $welcome);

// Stat cards
$welcome = str_replace('border border-slate-800/80', 'bg-white border border-slate-100 shadow-sm', $welcome);
// Fix the h3 in cards
$welcome = str_replace('<h3 class="font-bold text-base text-white">', '<h3 class="font-bold text-base text-[#1e255e]">', $welcome);
$welcome = str_replace('<p class="text-xs text-slate-400 mt-2', '<p class="text-xs text-slate-500 mt-2', $welcome);

// Fix "Pelajari Fitur" button
$welcome = str_replace('text-slate-300 bg-slate-900 hover:bg-slate-850 border border-slate-800', 'text-[#1e255e] bg-white hover:bg-slate-100 border border-slate-200 shadow-sm', $welcome);

// Footer
$welcome = str_replace('border-slate-900/60', 'border-slate-200', $welcome);

file_put_contents('resources/views/welcome.blade.php', $welcome);

echo "UI updated";
