<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// 1. Change top grid from 3 to 2 columns
$content = str_replace(
    '<!-- STUDENT DASHBOARD WIDGETS -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">',
    '<!-- STUDENT DASHBOARD WIDGETS -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">',
    $content
);

// 2. Extract AI Card
preg_match('/<!-- AI recommendation card \(Right section\) -->(.*?)<\/div>\s*<\/div>\s*<!-- BOTTOM AREA/s', $content, $matches);
$aiCardOriginal = $matches[0];

// Replace the original AI Card with empty string (it removes the closing div of the grid too, wait)
// Actually the AI Card block ends at line 324. The closing div for the grid is at 325.
// Let's precisely extract lines 293 to 324.

$content = preg_replace(
    '/<!-- AI recommendation card \(Right section\) -->.*?<\/div>\s*<\/div>\s*<!-- BOTTOM AREA/s',
    '</div>
            
            <!-- BOTTOM AREA',
    $content
);

// Now let's build the new full-width AI Banner and insert it before BOTTOM AREA
$aiBanner = '
            <!-- AI CAREER ADVISOR BANNER -->
            <div class="mb-8 p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 transition-all duration-300 hover:shadow-md relative overflow-hidden">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-indigo-50 dark:bg-white/5 flex items-center justify-center text-lg shadow-sm border border-indigo-100 dark:border-white/10">✨</div>
                        <div>
                            <h4 class="text-sm font-extrabold text-[#1e255e] dark:text-white uppercase tracking-wider">Talent Hub AI Career Advisor</h4>
                            <p class="text-[10px] text-slate-400 dark:text-slate-400 font-medium mt-0.5">Gemini 1.5 Flash - Panduan karir personal Anda</p>
                        </div>
                    </div>
                    <button wire:click="generateAiRecommendation" 
                        class="text-xs font-bold px-4 py-2.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 rounded-xl transition-colors border border-indigo-100 dark:border-white/10 shadow-sm flex items-center gap-2" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                        <span wire:loading.remove wire:target="generateAiRecommendation">Tanya AI Sekarang</span>
                        <span wire:loading wire:target="generateAiRecommendation">Sedang Memikirkan...</span>
                    </button>
                </div>
                
                <div class="mt-5 text-sm text-slate-650 dark:text-slate-300 leading-relaxed" wire:loading.class="hidden" wire:target="generateAiRecommendation">
                    @if($aiRecommendationText)
                        <div class="prose prose-sm md:prose-base dark:prose-invert max-w-none text-left">
                            {!! Str::markdown($aiRecommendationText) !!}
                        </div>
                    @else
                        <p class="italic text-slate-400 dark:text-slate-500 py-6 text-center text-xs">Klik tombol "Tanya AI Sekarang" di sudut kanan atas untuk mendapatkan panduan karir eksklusif yang disesuaikan dengan riwayat Anda.</p>
                    @endif
                </div>

                <!-- LOADING SCREEN -->
                <div wire:loading.flex wire:target="generateAiRecommendation" class="flex-col items-center justify-center py-12 text-center">
                    <div class="relative w-16 h-16 mx-auto mb-4">
                        <svg class="animate-spin w-full h-full text-indigo-100 dark:text-white/10" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="10"/>
                        </svg>
                        <svg class="animate-spin absolute top-0 left-0 w-full h-full text-indigo-600 dark:text-indigo-400" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="animation-direction: reverse; animation-duration: 1.5s;">
                            <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="10" stroke-dasharray="100 180" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <span class="font-extrabold text-[#1e255e] dark:text-white text-lg block">Gemini AI sedang menganalisis data Anda...</span>
                    <span class="text-slate-400 dark:text-slate-400 text-xs mt-1 block">Ini memakan waktu sekitar 3-5 detik.</span>
                </div>
            </div>
';

$content = str_replace('<!-- BOTTOM AREA', $aiBanner . "\n" . '            <!-- BOTTOM AREA', $content);

file_put_contents($file, $content);
echo "AI Card relocated and resized successfully.\n";
