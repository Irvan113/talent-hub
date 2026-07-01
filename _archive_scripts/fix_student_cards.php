<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// 1. AI Career Advisor Card
$content = str_replace(
    'class="p-7 bg-[#eaebfc] dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-indigo-100 dark:border-white/10 flex flex-col justify-between min-h-[240px]"',
    'class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[240px] transition-all duration-300 hover:shadow-md"',
    $content
);
$content = preg_replace(
    '/<h4 class="text-xs font-bold text-\[\#1e255e\] dark:text-white uppercase tracking-wider flex items-center gap-1">\s*<span>✨<\/span> AI Career Advisor\s*<\/h4>/',
    '<h4 class="text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider flex items-center gap-1">
                                <span>✨</span> AI Career Advisor
                            </h4>',
    $content
);
$content = str_replace(
    '<div class="flex items-center justify-between pb-3 border-b border-indigo-200/50">',
    '<div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-white/10">',
    $content
);
$content = str_replace(
    'class="text-[10px] font-bold px-3 py-1.5 bg-[#1e255e] hover:bg-indigo-900 text-white rounded-lg transition-colors"',
    'class="text-[10px] font-bold px-3 py-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 rounded-lg transition-colors border border-indigo-100 dark:border-white/10"',
    $content
);

// 2. Rekomendasi Penukaran Card
$content = str_replace(
    'class="p-7 bg-gradient-to-br from-pink-500 via-purple-500 to-indigo-600 text-white rounded-[2.5rem] shadow-xl shadow-purple-500/10 flex flex-col justify-between min-h-[300px] relative overflow-hidden"',
    'class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[300px] relative overflow-hidden transition-all duration-300 hover:shadow-md"',
    $content
);
$content = str_replace(
    '<div class="text-[10px] font-bold uppercase tracking-widest opacity-80">Rekomendasi Penukaran</div>',
    '<div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-400">Rekomendasi Penukaran</div>',
    $content
);
$content = str_replace(
    '<h4 class="text-xl font-black mt-3">Klaim Reward Populer</h4>',
    '<h4 class="text-xl font-black mt-3 text-[#1e255e] dark:text-white">Klaim Reward Populer</h4>',
    $content
);
$content = str_replace(
    '<p class="text-xs opacity-75 mt-1">Tukarkan akumulasi poin Anda untuk klaim hadiah resmi dari kampus!</p>',
    '<p class="text-xs text-slate-500 dark:text-slate-300 mt-1 leading-relaxed">Tukarkan akumulasi poin Anda untuk klaim hadiah resmi dari kampus!</p>',
    $content
);
$content = str_replace(
    'class="my-4 bg-white/20 border border-white/20 p-4 rounded-2xl backdrop-blur-md"',
    'class="my-4 bg-slate-50 dark:bg-white/5 border border-slate-100 dark:border-white/10 p-4 rounded-2xl"',
    $content
);
$content = preg_replace(
    '/<div class="text-\[10px\] font-bold uppercase opacity-85">Hadiah Unggulan:<\/div>\s*<div class="text-base font-extrabold mt-1 text-white truncate">/',
    '<div class="text-[10px] font-bold uppercase text-indigo-500 dark:text-indigo-400">Hadiah Unggulan:</div>
                            <div class="text-base font-extrabold mt-1 text-[#1e255e] dark:text-white truncate">',
    $content
);
$content = str_replace(
    '<div class="text-lg font-black mt-1 text-white">{{ $featuredReward->points_required }} <span class="text-xs font-normal">Poin</span></div>',
    '<div class="text-lg font-black mt-1 text-indigo-650">{{ $featuredReward->points_required }} <span class="text-xs font-normal text-slate-500">Poin</span></div>',
    $content
);
$content = str_replace(
    'class="my-4 bg-white/20 p-4 rounded-2xl backdrop-blur-md text-xs italic text-center"',
    'class="my-4 bg-slate-50 dark:bg-white/5 p-4 rounded-2xl border border-slate-100 dark:border-white/10 text-xs text-slate-500 dark:text-slate-400 italic text-center"',
    $content
);
$content = str_replace(
    '<a href="{{ route(\'dashboard\', [\'page\' => \'rewards\']) }}" wire:navigate class="block w-full py-2.5 bg-white text-center text-indigo-600 rounded-xl font-bold text-xs hover:bg-slate-100 transition-colors shadow-sm">',
    '<a href="{{ route(\'dashboard\', [\'page\' => \'rewards\']) }}" wire:navigate class="block w-full py-2.5 bg-indigo-50 dark:bg-white/5 text-center text-indigo-600 dark:text-white rounded-xl font-bold text-xs hover:bg-indigo-100 dark:hover:bg-white/10 transition-colors border border-indigo-100 dark:border-white/10">',
    $content
);

file_put_contents($file, $content);
echo "Student Cards styling fixed.\n";
