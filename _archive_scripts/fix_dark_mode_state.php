<?php
$appFile = 'resources/views/layouts/app.blade.php';
$appContent = file_get_contents($appFile);

// Remove Alpine from html tag
$appContent = preg_replace('/<html lang="([^"]+)" x-data="[^"]+" :class="[^"]+" x-init="[^"]+">/', '<html lang="$1">', $appContent);

// Add Vanilla JS to head
$script = <<<HTML
        <!-- Theme Script to prevent FOUC and handle Livewire navigate -->
        <script>
            function applyTheme() {
                if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
            applyTheme();
            document.addEventListener('livewire:navigated', applyTheme);
            
            // Global function to toggle theme
            window.toggleTheme = function() {
                const isDark = document.documentElement.classList.contains('dark');
                if (isDark) {
                    localStorage.setItem('theme', 'light');
                    document.documentElement.classList.remove('dark');
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: 'light' }));
                } else {
                    localStorage.setItem('theme', 'dark');
                    document.documentElement.classList.add('dark');
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: 'dark' }));
                }
            }
        </script>
HTML;

$appContent = str_replace('<!-- Fonts -->', $script . "\n\n        <!-- Fonts -->", $appContent);

// Fix body classes
$appContent = str_replace('bg-slate-50 dark:bg-slate-950', 'bg-slate-50 dark:bg-[#090d16]', $appContent);

file_put_contents($appFile, $appContent);


$navFile = 'resources/views/livewire/layout/navigation.blade.php';
$navContent = file_get_contents($navFile);

// Replace toggle button logic in navigation
$navContent = preg_replace('/<button @click="darkMode = !darkMode".*?>/s', '<button onclick="window.toggleTheme()" x-data="{ isDark: document.documentElement.classList.contains(\'dark\') }" @theme-changed.window="isDark = $event.detail === \'dark\'" class="w-full flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold text-white/80 hover:text-white hover:bg-white/5 transition-all duration-300">', $navContent);

// Fix the x-show inside the button
$navContent = str_replace('x-show="!darkMode"', 'x-show="!isDark"', $navContent);
$navContent = str_replace('x-show="darkMode"', 'x-show="isDark"', $navContent);

file_put_contents($navFile, $navContent);

echo "Dark mode state logic updated.\n";
