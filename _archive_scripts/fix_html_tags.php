<?php
$dashFile = 'resources/views/livewire/dashboard-manager.blade.php';
$dash = file_get_contents($dashFile);

// The button has a specific SVG inside it. We can find it easily.
// The broken block looks like this:
/*
<a href="..." ...>
    <svg ...></svg>
</button>
*/

// Let's just fix ANY instance where </a> is missing for the icon buttons
$pattern = '/(<a href="\{\{ route\(\'dashboard\', \[\'page\' => \'verify\'\]\) \}\}" wire:navigate class="h-10 w-10[^>]+>.*?<\/svg>\s*)<\/button>/s';
$dash = preg_replace($pattern, '$1</a>', $dash);

file_put_contents($dashFile, $dash);
echo "HTML tags fixed.\n";
