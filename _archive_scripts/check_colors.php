<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);
echo "text-[#1e255e]: " . substr_count($content, 'text-[#1e255e]') . "\n";
echo "dark:text-slate-100: " . substr_count($content, 'dark:text-slate-100') . "\n";
echo "dark:text-white: " . substr_count($content, 'dark:text-white') . "\n";
