<?php

$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// For Student: Opportunities tab.
// Find the card where the opportunity is shown to the student (not the admin edit form).
// It's in the @else part of @if($page === 'opportunities') @if(auth()->user()->isAdmin())
// We look for the <p class="text-xs text-slate-500 mt-2 min-h-[40px]">{{ $opp->description }}</p>
// and inject the apply button.

$studentApplyBtn = <<<HTML
                                <div>
                                    <h4 class="text-[9px] font-bold text-slate-400 uppercase mb-2">Kebutuhan Skill:</h4>
                                    <div class="flex flex-wrap gap-1 mb-4">
                                        @forelse(\$opp->requirements_skills ?: [] as \$sk)
                                            <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded-md">{{ \$sk }}</span>
                                        @empty
                                            <span class="text-[10px] text-slate-400 italic">Tidak ada spesifikasi khusus</span>
                                        @endforelse
                                    </div>
                                </div>
                                
                                @php
                                    \$myApplication = \$opp->applications->where('student_profile_id', auth()->user()->profile?->id)->first();
                                @endphp
                                
                                <div class="mt-4 border-t border-slate-100 pt-4">
                                    @if(\$myApplication)
                                        @if(\$myApplication->status === 'accepted')
                                            <div class="w-full text-center py-2 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-lg border border-emerald-100">Diterima 🎉</div>
                                        @elseif(\$myApplication->status === 'rejected')
                                            <div class="w-full text-center py-2 bg-rose-50 text-rose-600 text-xs font-bold rounded-lg border border-rose-100">Ditolak</div>
                                        @else
                                            <div class="w-full text-center py-2 bg-amber-50 text-amber-600 text-xs font-bold rounded-lg border border-amber-100">Sudah Dilamar (Menunggu)</div>
                                        @endif
                                    @else
                                        <button wire:click="applyOpportunity({{ \$opp->id }})" wire:loading.attr="disabled" class="w-full py-2 bg-indigo-650 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm transition-colors">
                                            Lamar Proyek Ini
                                        </button>
                                    @endif
                                </div>
HTML;

// Replacing inside the student view for opportunities
$content = preg_replace('/<div>\s*<h4 class="text-\[9px\] font-bold text-slate-400 uppercase mb-2">Kebutuhan Skill:<\/h4>.*?<\/div>\s*<\/div>/s', $studentApplyBtn . "\n                            </div>", $content, 1);


// For Admin: In the opportunities view, show applicants.
$adminApplicantsView = <<<HTML
                                <div class="flex justify-between items-center pt-3 border-t border-slate-100">
                                    <div class="text-[10px] text-slate-400 font-bold uppercase"><span class="text-indigo-600">{{ \$opp->applications->count() }}</span> Pelamar</div>
                                    <div class="flex gap-2">
                                        <button wire:click="editOpp({{ \$opp->id }})" class="text-indigo-650 hover:text-indigo-800 text-xs font-bold">Edit</button>
                                        <button wire:click="deleteOpp({{ \$opp->id }})" class="text-rose-500 hover:text-rose-700 text-xs font-bold">Hapus</button>
                                    </div>
                                </div>
                                
                                @if(\$opp->applications->count() > 0)
                                <div class="mt-4 space-y-2 border-t border-slate-100 pt-4" x-data="{ open: false }">
                                    <button @click="open = !open" class="w-full flex justify-between items-center text-xs font-bold text-slate-500 hover:text-slate-700 bg-slate-50 p-2 rounded-lg">
                                        <span>Lihat Daftar Pelamar</span>
                                        <span x-show="!open">▼</span><span x-show="open" style="display:none">▲</span>
                                    </button>
                                    <div x-show="open" style="display:none" class="space-y-2 mt-2">
                                        @foreach(\$opp->applications->sortByDesc('match_score') as \$app)
                                            <div class="p-3 bg-slate-50 rounded-lg border border-slate-100 flex items-center justify-between">
                                                <div>
                                                    <div class="font-bold text-xs text-slate-800">{{ \$app->studentProfile->user->name }}</div>
                                                    <div class="text-[10px] text-slate-500 mt-0.5">Match: <span class="{{ \$app->match_score >= 80 ? 'text-emerald-600' : 'text-amber-600' }} font-bold">{{ \$app->match_score }}%</span></div>
                                                </div>
                                                @if(\$app->status === 'pending')
                                                <div class="flex gap-1">
                                                    <button wire:click="acceptApplicant({{ \$app->id }})" class="px-2 py-1 bg-emerald-600 text-white text-[9px] font-bold rounded hover:bg-emerald-700">Terima</button>
                                                    <button wire:click="rejectApplicant({{ \$app->id }})" class="px-2 py-1 bg-rose-600 text-white text-[9px] font-bold rounded hover:bg-rose-700">Tolak</button>
                                                </div>
                                                @else
                                                <span class="text-[10px] font-bold {{ \$app->status === 'accepted' ? 'text-emerald-600' : 'text-rose-600' }}">{{ ucfirst(\$app->status) }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
HTML;

// Finding the admin's opportunity card actions
$content = preg_replace('/<div class="flex justify-between items-center pt-3 border-t border-slate-100">\s*<div class="text-\[10px\] text-slate-400 font-bold uppercase">Posting Aktif<\/div>\s*<div class="flex gap-2">\s*<button wire:click="editOpp\(\{\{ \$opp->id \}\}\)" class="text-indigo-650 hover:text-indigo-800 text-xs font-bold">Edit<\/button>\s*<button wire:click="deleteOpp\(\{\{ \$opp->id \}\}\)" class="text-rose-500 hover:text-rose-700 text-xs font-bold">Hapus<\/button>\s*<\/div>\s*<\/div>/', $adminApplicantsView, $content, 1);

file_put_contents($file, $content);
echo "Frontend apply updated";
