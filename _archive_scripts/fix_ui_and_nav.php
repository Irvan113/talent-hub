<?php
// 1. Fix Navigation Bug in dashboard-manager.blade.php
$dashFile = 'resources/views/livewire/dashboard-manager.blade.php';
$dash = file_get_contents($dashFile);

$replacements = [
    '<button wire:click="$set(\'page\', \'verify\')" class="h-10 w-10 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-bold flex items-center justify-center transition-colors">' => '<a href="{{ route(\'dashboard\', [\'page\' => \'verify\']) }}" wire:navigate class="h-10 w-10 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-bold flex items-center justify-center transition-colors">',
    
    '<button wire:click="$set(\'page\', \'verify\')" class="text-xs font-bold text-indigo-650 hover:underline text-left mt-3">' => '<a href="{{ route(\'dashboard\', [\'page\' => \'verify\']) }}" wire:navigate class="block text-xs font-bold text-indigo-650 hover:underline text-left mt-3">',
    
    '<button wire:click="$set(\'page\', \'opportunities\')" class="text-xs font-bold text-indigo-650 hover:underline">' => '<a href="{{ route(\'dashboard\', [\'page\' => \'opportunities\']) }}" wire:navigate class="inline-block text-xs font-bold text-indigo-650 hover:underline">',
    
    '<button wire:click="$set(\'page\', \'rewards\')" class="w-full py-2.5 bg-white text-indigo-600 rounded-xl font-bold text-xs hover:bg-slate-100 transition-colors shadow-sm">' => '<a href="{{ route(\'dashboard\', [\'page\' => \'rewards\']) }}" wire:navigate class="block w-full py-2.5 bg-white text-center text-indigo-600 rounded-xl font-bold text-xs hover:bg-slate-100 transition-colors shadow-sm">'
];

foreach ($replacements as $old => $new) {
    // Find the position of the old tag
    $pos = strpos($dash, $old);
    if ($pos !== false) {
        // Find the matching </button> and replace with </a>
        $buttonEndPos = strpos($dash, '</button>', $pos);
        if ($buttonEndPos !== false) {
            $dash = substr_replace($dash, '</a>', $buttonEndPos, strlen('</button>'));
            $dash = str_replace($old, $new, $dash);
        }
    }
}
file_put_contents($dashFile, $dash);

// 2. Fix Logo Link in navigation.blade.php
$navFile = 'resources/views/livewire/layout/navigation.blade.php';
$nav = file_get_contents($navFile);

$nav = str_replace(
    '<div class="flex items-center gap-3 font-extrabold text-xl tracking-tight text-white border-b border-white/10 pb-5">',
    '<a href="{{ route(\'dashboard\') }}" wire:navigate class="flex items-center gap-3 font-extrabold text-xl tracking-tight text-white border-b border-white/10 pb-5 hover:opacity-80 transition-opacity">',
    $nav
);
$nav = preg_replace(
    '/(<span class="p-2 bg-white\/10 text-white rounded-2xl text-lg">🎓<\/span>\s*<span>Talent Hub<\/span>\s*)<\/div>/s',
    '$1</a>',
    $nav
);

// Discord sidebar color `#1e1f22` for sidebar instead of `#1e255e`
$nav = str_replace('bg-[#1e255e]', 'bg-[#1e1f22]', $nav);
file_put_contents($navFile, $nav);

// 3. Global Discord Dark Mode Palette replacements
function replaceColors($dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $path = $file->getPathname();
            $content = file_get_contents($path);
            $newContent = $content;
            
            // Navy colors to Discord grays
            $newContent = str_replace('#090d16', '#313338', $newContent); // Main BG
            $newContent = str_replace('#151b3b', '#2b2d31', $newContent); // Cards
            $newContent = str_replace('#0f142e', '#1e1f22', $newContent); // Darker
            $newContent = str_replace('#1e2650', '#232428', $newContent); // Lighter
            
            // Also some elements were hardcoded with `#1e255e` (navy) which looks out of place in dark mode
            // wait, #1e255e is the primary brand color for light mode! Don't touch unless it's dark:bg-[#1e255e]
            // We'll leave the text-[#1e255e] alone because they have dark:text-white
            
            // Make the AI widget modal Discord-like instead of #1e255e
            $newContent = str_replace('bg-[#1e255e] border border-indigo-900', 'bg-[#1e1f22] border border-black/20', $newContent);
            
            if ($content !== $newContent) {
                file_put_contents($path, $newContent);
            }
        }
    }
}
replaceColors('resources/views');

echo "UI tweaks and palette applied.\n";
