<?php

$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// 1. Student Dashboard Header
// Looking for: <p class="text-sm text-indigo-200 mt-2">Selamat datang kembali! Anda saat ini berada di peringkat...</p>
$studentBadgesHtml = <<<HTML
<p class="text-sm text-indigo-200 mt-2 mb-3">Selamat datang kembali! Anda saat ini berada di peringkat...</p>
                    @if(auth()->user()->profile && auth()->user()->profile->badges->count() > 0)
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach(auth()->user()->profile->badges as \$badge)
                                <div class="px-3 py-1 bg-white/10 rounded-full border border-white/20 text-xs font-bold flex items-center gap-1.5 shadow-sm backdrop-blur-sm hover:bg-white/20 cursor-pointer" title="{{ \$badge->description }}">
                                    <span>{{ \$badge->icon }}</span>
                                    <span>{{ \$badge->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
HTML;

$content = preg_replace('/<p class="text-sm text-indigo-200 mt-2">Selamat datang kembali! Anda saat ini berada di peringkat...<\/p>/', $studentBadgesHtml, $content, 1);


// 2. Public CV Modal
// Looking for: <!-- Badges will go here in Phase 3 -->\s*<span class="text-xs text-slate-400 italic">Segera Hadir\.\.\.<\/span>
$publicBadgesHtml = <<<HTML
                                    @forelse(\$publicProfileData->badges as \$badge)
                                        <div class="px-3 py-1.5 bg-indigo-50 rounded-xl border border-indigo-100 text-indigo-800 text-xs font-bold flex items-center gap-1.5 shadow-sm cursor-help" title="{{ \$badge->description }}">
                                            <span class="text-sm">{{ \$badge->icon }}</span>
                                            <span>{{ \$badge->name }}</span>
                                        </div>
                                    @empty
                                        <span class="text-xs text-slate-400 italic">Belum ada lencana yang diraih.</span>
                                    @endforelse
HTML;

$content = preg_replace('/<!-- Badges will go here in Phase 3 -->\s*<span class="text-xs text-slate-400 italic">Segera Hadir\.\.\.<\/span>/s', $publicBadgesHtml, $content, 1);

file_put_contents($file, $content);
echo "Frontend badges updated\n";
