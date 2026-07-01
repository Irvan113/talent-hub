<?php

$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// We will use regex to find and remove @if(session()->has('...')) blocks.
// They usually look like:
// @if (session()->has('...'))
//     <div ...>
//         ... {{ session(...) }} ...
//     </div>
// @endif
// Sometimes there is an @elseif for error.

$content = preg_replace('/@if\s*\(\s*session\(\)->has\([^\)]+\)\s*\)\s*<div[^>]*>.*?<\/div>\s*(?:@elseif\s*\(\s*session\(\)->has\([^\)]+\)\s*\)\s*<div[^>]*>.*?<\/div>\s*)*@endif/s', '', $content);

file_put_contents($file, $content);
echo "Alerts removed";
