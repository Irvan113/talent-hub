<?php
$file = 'resources/views/layouts/app.blade.php';
$content = file_get_contents($file);

// Replace <html> tag
$htmlTag = '<html lang="{{ str_replace(\'_\', \'-\', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem(\'theme\') === \'dark\' || (!(\'theme\' in localStorage) && window.matchMedia(\'(prefers-color-scheme: dark)\').matches) }" :class="{ \'dark\': darkMode }" x-init="\$watch(\'darkMode\', val => localStorage.setItem(\'theme\', val ? \'dark\' : \'light\'))">';
$content = preg_replace('/<html.*?>/', $htmlTag, $content, 1);

// Replace <body> tag to include dark mode classes
$bodyTag = '<body class="font-sans antialiased bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors duration-300">';
$content = preg_replace('/<body.*?>/', $bodyTag, $content, 1);

file_put_contents($file, $content);
echo "App blade updated for Dark Mode wrapper";
