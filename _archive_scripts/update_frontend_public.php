<?php

$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// 1. Leaderboard: make name clickable
$content = preg_replace('/<div class="font-extrabold text-\[#1e255e\]">\{\{ \$lb->user->name \}\}<\/div>/', '<button wire:click="viewPublicProfile({{ $lb->id }})" class="font-extrabold text-[#1e255e] hover:text-indigo-650 hover:underline transition-colors text-left">{{ $lb->user->name }}</button>', $content);

// 2. Admin Students Table: make name clickable
// Search for: <div class="font-bold text-sm text-slate-800">{{ $st->user->name }}</div>
$content = preg_replace('/<div class="font-bold text-sm text-slate-800">\{\{ \$st->user->name \}\}<\/div>/', '<button wire:click="viewPublicProfile({{ $st->id }})" class="font-bold text-sm text-slate-800 hover:text-indigo-650 hover:underline transition-colors text-left">{{ $st->user->name }}</button>', $content);


// 3. Add the Modal HTML at the very end before the last closing </div> (Wait, the root element is just a <div>)
// The file ends with </div>.
$modalHtml = <<<HTML

    <!-- PUBLIC PROFILE MODAL -->
    @if(\$showPublicProfileModal && \$publicProfileData)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-[#090d16]/70 backdrop-blur-sm" wire:click="closePublicProfile"></div>
            
            <!-- Modal Content -->
            <div class="relative w-full max-w-2xl bg-white rounded-[2.5rem] shadow-2xl overflow-hidden animate-fade-in-up">
                <!-- Cover Banner -->
                <div class="h-32 bg-gradient-to-r from-[#1e255e] to-indigo-600 relative">
                    <button wire:click="closePublicProfile" class="absolute top-4 right-4 text-white/70 hover:text-white bg-black/20 hover:bg-black/40 rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                        ✕
                    </button>
                </div>
                
                <div class="px-8 pb-8">
                    <!-- Avatar & Basic Info -->
                    <div class="flex flex-col sm:flex-row gap-6 relative -top-12">
                        <div class="w-24 h-24 rounded-2xl bg-white shadow-lg border-4 border-white flex items-center justify-center font-black text-3xl text-indigo-500 overflow-hidden shrink-0">
                            {{ strtoupper(substr(\$publicProfileData->user->name, 0, 2)) }}
                        </div>
                        <div class="pt-14 sm:pt-14 flex-1">
                            <h2 class="text-2xl font-black text-[#1e255e]">{{ \$publicProfileData->user->name }}</h2>
                            <div class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-wider">
                                {{ \$publicProfileData->department ?: 'Program Studi Belum Diisi' }} • NIM: {{ \$publicProfileData->nim ?: '-' }}
                            </div>
                        </div>
                        <div class="pt-2 sm:pt-14 text-left sm:text-right">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Poin</div>
                            <div class="text-2xl font-black text-emerald-600">{{ \$publicProfileData->points }} ⚡</div>
                        </div>
                    </div>
                    
                    <!-- Bio & Rank -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-2">
                        <div class="md:col-span-2 space-y-4">
                            <div>
                                <h3 class="text-sm font-bold text-[#1e255e] mb-2">Tentang Saya</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ \$publicProfileData->bio ?: 'Mahasiswa ini belum menuliskan bio.' }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-bold text-[#1e255e] mb-2 border-b border-slate-100 pb-2">Keahlian Terverifikasi</h3>
                                <div class="flex flex-wrap gap-2 mt-3">
                                    @forelse(\$publicProfileData->skills as \$skill)
                                        <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-100 shadow-sm flex items-center gap-1.5">
                                            <span>✓</span> {{ \$skill->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400 italic">Belum ada skill yang diverifikasi kampus.</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Peringkat Saat Ini</div>
                                @php \$rank = \$publicProfileData->rank; @endphp
                                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-black border bg-white {{ \$rank['class'] }} shadow-sm w-full justify-center">
                                    <span class="text-xl">{{ \$rank['emoji'] }}</span>
                                    <span>{{ \$rank['name'] }}</span>
                                </div>
                            </div>
                            
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Lencana Prestasi</div>
                                <div class="flex flex-wrap gap-2">
                                    <!-- Badges will go here in Phase 3 -->
                                    <span class="text-xs text-slate-400 italic">Segera Hadir...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
HTML;

// Insert modal before the final closing div.
// Dashboard-manager.blade.php starts with <div> and ends with </div>.
$content = preg_replace('/<\/div>\s*$/', $modalHtml . "\n</div>\n", $content);

file_put_contents($file, $content);
echo "Frontend public updated";
