<?php
$file = 'resources/views/welcome.blade.php';
$content = file_get_contents($file);

$replacements = [
    'bg-white' => 'bg-white dark:bg-slate-900',
    'bg-slate-50' => 'bg-slate-50 dark:bg-slate-950',
    'border-slate-100' => 'border-slate-100 dark:border-slate-800',
    'border-slate-200' => 'border-slate-200 dark:border-slate-800',
    'text-[#1e255e]' => 'text-[#1e255e] dark:text-slate-100',
    'text-slate-400' => 'text-slate-400 dark:text-slate-500',
    'text-slate-500' => 'text-slate-500 dark:text-slate-400',
    'text-slate-600' => 'text-slate-600 dark:text-slate-300',
    'text-slate-700' => 'text-slate-700 dark:text-slate-200',
    'text-slate-800' => 'text-slate-800 dark:text-slate-100',
    'bg-slate-100' => 'bg-slate-100 dark:bg-slate-800',
];

foreach ($replacements as $light => $dark) {
    $content = preg_replace("/\b" . preg_quote($light, '/') . "\b(?!\s+dark:)/", $dark, $content);
}

// Ensure the html tag has the alpine data
if (!str_contains($content, 'x-data="{ darkMode')) {
    $htmlTag = '<html lang="{{ str_replace(\'_\', \'-\', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem(\'theme\') === \'dark\' || (!(\'theme\' in localStorage) && window.matchMedia(\'(prefers-color-scheme: dark)\').matches) }" :class="{ \'dark\': darkMode }" x-init="\$watch(\'darkMode\', val => localStorage.setItem(\'theme\', val ? \'dark\' : \'light\'))">';
    $content = preg_replace('/<html.*?>/', $htmlTag, $content, 1);
}

// Add the Dark Mode Toggle to the header
$toggleBtn = <<<BTN
<button @click="darkMode = !darkMode" class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors ml-4 border border-slate-200 dark:border-slate-700 text-sm">
    <span x-show="!darkMode">🌙</span>
    <span x-show="darkMode" style="display:none">☀️</span>
</button>
BTN;

// Insert toggle next to "Register" or "Masuk Dashboard" button in navbar
$content = preg_replace('/<\/nav>\s*@endif\s*<\/header>/', $toggleBtn . "\n                </nav>\n            @endif\n        </header>", $content);

file_put_contents($file, $content);
echo "Welcome updated for Dark Mode\n";
