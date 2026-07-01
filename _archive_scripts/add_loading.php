<?php

$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// Add loading to wire:click buttons
$content = preg_replace_callback('/<button\s+wire:click="([^"]+)"([^>]*)>/', function($m) {
    // Check if it already has wire:loading
    if (str_contains($m[0], 'wire:loading')) {
        return $m[0];
    }
    
    // Check if it's a pagination or minor button (like edit/delete which shouldn't block the whole UI unnecessarily)
    if (str_contains($m[1], '$set') || str_contains($m[1], 'edit') || str_contains($m[1], 'delete')) {
        return $m[0]; // skip minor interactions for now
    }
    
    return '<button wire:click="' . $m[1] . '"' . $m[2] . ' wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">';
}, $content);

// Add loading to type="submit"
$content = preg_replace_callback('/<button\s+type="submit"([^>]*)>/', function($m) {
    if (str_contains($m[0], 'wire:loading')) {
        return $m[0];
    }
    return '<button type="submit"' . $m[1] . ' wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">';
}, $content);


file_put_contents($file, $content);
echo "Added loading states";
