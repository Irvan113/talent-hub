<?php
$files = [
    'resources/views/livewire/dashboard-manager.blade.php',
    'resources/views/welcome.blade.php'
];

$replacements = [
    // Backgrounds
    'bg-white' => 'bg-white dark:bg-[#151b3b]',
    'bg-slate-50' => 'bg-slate-50 dark:bg-[#0f142e]',
    'bg-slate-50/50' => 'bg-slate-50/50 dark:bg-[#151b3b]/50',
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
    'border-slate-50' => 'border-slate-50 dark:border-white/5',
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    
    // Clean up
    $content = preg_replace('/\s+dark:text-slate-[0-9]+/', '', $content);
    $content = preg_replace('/\s+dark:bg-slate-[0-9]+(?:\/[0-9]+)?/', '', $content);
    $content = preg_replace('/\s+dark:border-slate-[0-9]+(?:\/[0-9]+)?/', '', $content);
    $content = preg_replace('/\s+dark:text-white/', '', $content);
    $content = preg_replace('/\s+dark:bg-\[.*?\](?:\/[0-9]+)?/', '', $content);
    $content = preg_replace('/\s+dark:border-white\/[0-9]+/', '', $content);
    
    // We will do string replacement cautiously.
    // Let's explode by class=" and process each class string
    $parts = explode('class="', $content);
    for ($i = 1; $i < count($parts); $i++) {
        $endPos = strpos($parts[$i], '"');
        if ($endPos !== false) {
            $classStr = substr($parts[$i], 0, $endPos);
            $classes = explode(' ', $classStr);
            $newClasses = [];
            foreach ($classes as $c) {
                $newClasses[] = $c;
                if (isset($replacements[$c])) {
                    // Extract the dark part from replacements array
                    $darkPart = explode(' ', $replacements[$c])[1];
                    $newClasses[] = $darkPart;
                }
            }
            $newClassStr = implode(' ', array_unique(array_filter($newClasses)));
            $parts[$i] = $newClassStr . substr($parts[$i], $endPos);
        }
    }
    
    $content = implode('class="', $parts);
    
    // Special fix for Demo Helper Tool
    // Make sure we have the correct styling for the demo tool in both modes
    if (strpos($file, 'dashboard') !== false) {
        $content = str_replace(
            'bg-[#1e255e] dark:bg-[#151b3b] text-white shadow-2xl border border-[#1e255e]/20 dark:border-white/10',
            'bg-slate-900 shadow-2xl',
            $content
        );
        $content = str_replace(
            'bg-slate-900 shadow-2xl', 
            'bg-slate-800 dark:bg-slate-900 shadow-2xl border border-slate-700 dark:border-slate-800 text-white', 
            $content
        );
        
        $content = str_replace(
            'border-none text-slate-800 dark:text-slate-800 bg-white dark:bg-white',
            'border-none text-slate-800',
            $content
        );
        $content = str_replace(
            'border-none text-slate-800',
            'border-none text-slate-900 bg-slate-50',
            $content
        );
    }
    
    file_put_contents($file, $content);
}
echo "Colors rebuilt using parser\n";
