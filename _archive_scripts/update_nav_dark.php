<?php
$file = 'resources/views/livewire/layout/navigation.blade.php';
$content = file_get_contents($file);

$toggleHtml = <<<HTML
        <!-- Dark Mode Toggle & Logout -->
        <div class="mt-8 pt-6 border-t border-white/10 flex items-center justify-between">
            <button @click="darkMode = !darkMode" class="flex items-center justify-center p-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white transition-colors border border-white/5" title="Toggle Dark Mode">
                <span x-show="!darkMode">🌙</span>
                <span x-show="darkMode" style="display:none">☀️</span>
            </button>
            <button wire:click="logout" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-white/70 hover:text-white hover:bg-white/10 rounded-xl transition-all group">
                <span class="opacity-70 group-hover:opacity-100 transition-opacity">🚪</span>
                Log Out
            </button>
        </div>
HTML;

// Replace the old Logout section which is at the bottom of the sidebar.
// Searching for: <!-- Logout --> ... </aside>
$content = preg_replace('/<!-- Logout -->\s*<div class="mt-8 pt-6 border-t border-white\/10">\s*<button wire:click="logout".*?<\/button>\s*<\/div>/s', $toggleHtml, $content);

file_put_contents($file, $content);
echo "Nav updated for Dark Mode\n";
