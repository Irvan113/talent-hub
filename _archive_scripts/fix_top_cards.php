<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// 1. Pending Review Card
$content = str_replace(
    'class="p-6 bg-[#1e255e] text-white rounded-[2rem] shadow-sm flex flex-col justify-between transition-all duration-300 hover:shadow-md"',
    'class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between transition-all duration-300 hover:shadow-md"',
    $content
);
$content = str_replace(
    'class="h-10 w-10 rounded-xl bg-white dark:bg-[#2b2d31] text-white flex items-center justify-center text-lg">🛡️</div>',
    'class="h-10 w-10 rounded-xl bg-rose-500/10 text-rose-600 flex items-center justify-center text-lg">🛡️</div>',
    $content
);
$content = preg_replace(
    '/<div class="text-\[10px\] font-bold text-indigo-300 uppercase tracking-wider">Pending Review<\/div>\s*<div class="text-2xl font-extrabold text-white mt-1">/',
    '<div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Pending Review</div>
                            <div class="text-2xl font-extrabold text-[#1e255e] dark:text-white mt-1">',
    $content
);

// 2. AI Recommendations / Featured Card
$content = str_replace(
    'class="p-7 bg-gradient-to-br from-indigo-500 via-indigo-600 to-purple-600 text-white rounded-[2rem] shadow-sm flex flex-col justify-between min-h-[220px]"',
    'class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[220px] transition-all duration-300 hover:shadow-md"',
    $content
);
$content = str_replace(
    '<div class="text-[10px] font-bold uppercase tracking-wider opacity-80">Rekomendasi AI Advisor</div>',
    '<div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Rekomendasi AI Advisor</div>',
    $content
);
$content = str_replace(
    '<h4 class="text-lg font-extrabold mt-3">Link & Match Talenta Otomatis</h4>',
    '<h4 class="text-lg font-extrabold text-[#1e255e] dark:text-white mt-3">Link & Match Talenta Otomatis</h4>',
    $content
);
$content = str_replace(
    '<p class="text-xs opacity-75 mt-2 leading-relaxed">',
    '<p class="text-xs text-slate-500 dark:text-slate-300 mt-2 leading-relaxed">',
    $content
);
$content = str_replace(
    '<div class="pt-4 border-t border-white/10 flex items-center justify-between">',
    '<div class="pt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between">',
    $content
);
$content = str_replace(
    '<span class="text-xs font-bold bg-white dark:bg-[#2b2d31] px-3 py-1 rounded-full border border-white/10">Active Gemini-1.5-Flash</span>',
    '<span class="text-xs font-bold text-[#1e255e] dark:text-white bg-slate-50 dark:bg-white/5 px-3 py-1 rounded-full border border-slate-200 dark:border-white/10">Active Gemini-1.5-Flash</span>',
    $content
);
$content = str_replace(
    '<div class="h-8 w-8 rounded-lg bg-white dark:bg-[#2b2d31] text-indigo-600 flex items-center justify-center font-bold text-xs shadow-sm">',
    '<div class="h-8 w-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs shadow-sm border border-indigo-100">',
    $content
);

file_put_contents($file, $content);
echo "Cards styling fixed.\n";
