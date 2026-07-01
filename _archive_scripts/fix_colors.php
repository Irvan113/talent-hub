<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// First, let's clean up any previous dark: classes that might be misplaced or incomplete
$content = preg_replace('/\s+dark:text-slate-[0-9]+/', '', $content);
$content = preg_replace('/\s+dark:bg-slate-[0-9]+(?:\/[0-9]+)?/', '', $content);
$content = preg_replace('/\s+dark:border-slate-[0-9]+(?:\/[0-9]+)?/', '', $content);
$content = preg_replace('/\s+dark:text-white/', '', $content);

// Now apply proper dark mode classes consistently
$replacements = [
    // Backgrounds
    'bg-white' => 'bg-white dark:bg-[#151b3b]', // Custom dark navy for cards
    'bg-slate-50/50' => 'bg-slate-50/50 dark:bg-[#151b3b]/50',
    'bg-slate-50' => 'bg-slate-50 dark:bg-[#0f142e]',
    'bg-slate-100' => 'bg-slate-100 dark:bg-[#1e2650]',
    
    // Text colors
    'text-[#1e255e]' => 'text-[#1e255e] dark:text-white',
    'text-slate-400' => 'text-slate-400 dark:text-slate-400',
    'text-slate-500' => 'text-slate-500 dark:text-slate-300',
    'text-slate-600' => 'text-slate-600 dark:text-slate-200',
    'text-slate-700' => 'text-slate-700 dark:text-slate-100',
    'text-slate-800' => 'text-slate-800 dark:text-slate-50',
    'text-slate-900' => 'text-slate-900 dark:text-white',
    
    // Borders
    'border-slate-100' => 'border-slate-100 dark:border-white/10',
    'border-slate-200' => 'border-slate-200 dark:border-white/10',
    'border-slate-300' => 'border-slate-300 dark:border-white/20',
];

foreach ($replacements as $light => $dark) {
    // Avoid double replacing if a string is a substring of another.
    // e.g., bg-slate-50 vs bg-slate-50/50. We handle /50 first by ordering the array smartly.
    // Use str_replace because it's predictable, but we need to ensure we have boundaries.
    
    // But str_replace is safer than regex \b here because of special characters like # and [ ]
    // Let's use a regex that matches the class followed by space, quote, or end of string.
    $pattern = '/(?<![\w\-])' . preg_quote($light, '/') . '(?=[\s"\'])/';
    $content = preg_replace($pattern, $dark, $content);
}

// Demo Helper Tool Fix
// It currently uses bg-slate-900 text-white. Let's make it more natural.
$content = str_replace('bg-slate-900 text-white shadow-2xl', 'bg-[#1e255e] dark:bg-[#151b3b] text-white shadow-2xl border border-[#1e255e]/20 dark:border-white/10', $content);

// Inputs in Demo Tool:
// <input type="number" ... class="w-full text-xs px-3 py-2 rounded-lg border-none text-slate-800">
$content = str_replace('border-none text-slate-800', 'border-none text-slate-800 dark:text-slate-800 bg-white dark:bg-white', $content);

file_put_contents($file, $content);
echo "Colors fixed in dashboard\n";
