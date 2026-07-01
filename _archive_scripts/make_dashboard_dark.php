<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

$replacements = [
    'bg-white' => 'bg-white dark:bg-slate-900',
    'bg-slate-50' => 'bg-slate-50 dark:bg-slate-800/50',
    'border-slate-100' => 'border-slate-100 dark:border-slate-800',
    'border-slate-200' => 'border-slate-200 dark:border-slate-700',
    'text-[#1e255e]' => 'text-[#1e255e] dark:text-slate-100',
    'text-slate-400' => 'text-slate-400 dark:text-slate-500',
    'text-slate-500' => 'text-slate-500 dark:text-slate-400',
    'text-slate-600' => 'text-slate-600 dark:text-slate-300',
    'text-slate-700' => 'text-slate-700 dark:text-slate-200',
    'text-slate-800' => 'text-slate-800 dark:text-slate-100',
    'text-slate-850' => 'text-slate-850 dark:text-white',
    'bg-slate-100' => 'bg-slate-100 dark:bg-slate-800',
];

// To prevent double replacing (e.g. if I run script twice), we first strip existing dark classes we added.
// Wait, I haven't added them yet. I will just replace using regex.
foreach ($replacements as $light => $dark) {
    // Only replace if it doesn't already have dark: right after it
    $content = preg_replace("/\b" . preg_quote($light, '/') . "\b(?!\s+dark:)/", $dark, $content);
}

// Special case: "bg-slate-50 dark:bg-slate-800/50/50" if bg-slate-50/50 was partially replaced.
// Since I did bg-slate-50 first, bg-slate-50/50 became bg-slate-50 dark:bg-slate-800/50/50. Let's fix that.
$content = str_replace('dark:bg-slate-800/50/50', 'dark:bg-slate-800/50', $content);
$content = str_replace('dark:bg-slate-800/50/30', 'dark:bg-slate-800/30', $content);
$content = str_replace('dark:bg-slate-800/50/40', 'dark:bg-slate-800/40', $content);

file_put_contents($file, $content);
echo "Dashboard updated for Dark Mode\n";
