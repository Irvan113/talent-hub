<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// Replace progress bar text
$searchProgressText = '<div class="flex justify-between text-xs font-bold">
                                        <span>Progres Aktif</span>
                                        <span>{{ $myRank[\'progress_percent\'] }}%</span>
                                    </div>';

$replaceProgressText = '<div class="flex justify-between text-xs font-bold">
                                        <span>Progres Aktif</span>
                                        <span>{{ $myRank[\'active_points\'] }}/{{ $myRank[\'target_points\'] }} Poin</span>
                                    </div>';

$content = str_replace($searchProgressText, $replaceProgressText, $content);

// Replace cycle text
$searchCycle = '<span>Siklus Reset: <strong>{{ $myRank[\'reset_date\'] }}</strong></span>';
$replaceCycle = '<span>Hari <strong>{{ $myRank[\'days_elapsed\'] }}/{{ $myRank[\'total_days\'] }}</strong> (T.A. berakhir {{ $myRank[\'reset_date\'] }})</span>';

$content = str_replace($searchCycle, $replaceCycle, $content);

file_put_contents($file, $content);
echo "UI updated successfully.\n";
