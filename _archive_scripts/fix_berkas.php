<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

$content = str_replace(
    'class="p-6 bg-[#1e255e] text-white rounded-[2.5rem] shadow-sm flex flex-col justify-between transition-all duration-300 hover:shadow-md"',
    'class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between transition-all duration-300 hover:shadow-md"',
    $content
);
$content = str_replace(
    'class="h-10 w-10 rounded-xl bg-white dark:bg-[#2b2d31] text-white flex items-center justify-center text-lg">📤</div>',
    'class="h-10 w-10 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-lg">📤</div>',
    $content
);
$content = preg_replace(
    '/<div class="text-\[9px\] font-bold text-indigo-300 uppercase tracking-wider">Berkas Pending<\/div>\s*<div class="text-2xl font-extrabold text-white mt-1">/',
    '<div class="text-[9px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Berkas Pending</div>
                            <div class="text-2xl font-extrabold text-[#1e255e] dark:text-white mt-1">',
    $content
);

file_put_contents($file, $content);
echo "Berkas Pending card fixed.\n";
