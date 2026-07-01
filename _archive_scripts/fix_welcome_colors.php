<?php
$file = 'resources/views/welcome.blade.php';
$content = file_get_contents($file);

// First, clean up previous dark mode classes
$content = preg_replace('/\s+dark:text-slate-[0-9]+/', '', $content);
$content = preg_replace('/\s+dark:bg-slate-[0-9]+(?:\/[0-9]+)?/', '', $content);
$content = preg_replace('/\s+dark:border-slate-[0-9]+(?:\/[0-9]+)?/', '', $content);
$content = preg_replace('/\s+dark:text-white/', '', $content);
$content = preg_replace('/\s+dark:bg-\[.*?\](?:\/[0-9]+)?/', '', $content);
$content = preg_replace('/\s+dark:text-\[.*?\]/', '', $content);

// Apply custom deep navy colors for dark mode to make it look premium
$replacements = [
    'bg-slate-50' => 'bg-slate-50 dark:bg-[#090d16]',
    'bg-white' => 'bg-white dark:bg-[#151b3b]',
    'bg-slate-100' => 'bg-slate-100 dark:bg-[#1e2650]',
    
    'text-[#1e255e]' => 'text-[#1e255e] dark:text-white',
    'text-slate-400' => 'text-slate-400 dark:text-slate-400',
    'text-slate-500' => 'text-slate-500 dark:text-slate-300',
    'text-slate-600' => 'text-slate-600 dark:text-slate-200',
    'text-slate-800' => 'text-slate-800 dark:text-slate-50',
    
    'border-slate-100' => 'border-slate-100 dark:border-white/10',
    'border-slate-200' => 'border-slate-200 dark:border-white/10',
];

foreach ($replacements as $light => $dark) {
    $pattern = '/(?<![\w\-])' . preg_quote($light, '/') . '(?=[\s"\'])/';
    $content = preg_replace($pattern, $dark, $content);
}

file_put_contents($file, $content);
echo "Colors fixed in welcome\n";
