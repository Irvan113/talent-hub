<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// 1. AI Career Advisor Card
$content = str_replace(
    "class=\"p-7 bg-[#eaebfc] rounded-[2.5rem]",
    "class=\"p-7 bg-[#eaebfc] dark:bg-[#151b3b] rounded-[2.5rem]",
    $content
);
$content = str_replace(
    "border border-indigo-100 flex flex-col justify-between min-h-[240px]\"",
    "border border-indigo-100 dark:border-white/10 flex flex-col justify-between min-h-[240px]\"",
    $content
);

// 2. Rekomendasi Penukaran Card
$content = str_replace(
    "class=\"my-4 bg-white dark:bg-[#151b3b] border border-white/20 p-4 rounded-2xl backdrop-blur-md\"",
    "class=\"my-4 bg-white/20 border border-white/20 p-4 rounded-2xl backdrop-blur-md\"",
    $content
);
$content = str_replace(
    "class=\"my-4 bg-white dark:bg-[#151b3b] p-4 rounded-2xl backdrop-blur-md text-xs italic text-center\"",
    "class=\"my-4 bg-white/20 p-4 rounded-2xl backdrop-blur-md text-xs italic text-center\"",
    $content
);
$content = str_replace(
    "class=\"w-full py-2.5 bg-white dark:bg-[#151b3b] text-indigo-600 rounded-xl font-bold text-xs hover:bg-slate-100 transition-colors shadow-sm\"",
    "class=\"w-full py-2.5 bg-white text-indigo-600 rounded-xl font-bold text-xs hover:bg-slate-100 transition-colors shadow-sm\"",
    $content
);

// 3. Klaim Hadiah Button
$content = str_replace(
    "'bg-slate-100 text-slate-400 dark:text-slate-400 cursor-not-allowed' }}\"",
    "'bg-slate-100 dark:bg-white/5 text-slate-400 dark:text-slate-500 cursor-not-allowed' }}\"",
    $content
);

// 4. Bulat Keahlian di Lowongan Loker
// Find: 'bg-slate-50 text-slate-500 dark:text-slate-300 border-slate-100'
$content = str_replace(
    "'bg-slate-50 text-slate-500 dark:text-slate-300 border-slate-100'",
    "'bg-slate-50 dark:bg-white/5 text-slate-500 dark:text-slate-300 border-slate-100 dark:border-white/10'",
    $content
);

file_put_contents($file, $content);
echo "Final UI fixes applied.\n";
