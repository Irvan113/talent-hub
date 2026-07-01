<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

$search = '<!-- Rank & Level RPG Card (Datberry Latest Uploads clone) -->
                <div class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[240px] transition-all duration-300 hover:shadow-md">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-widest">Level Lencana RPG</div>
                        @php $myRank = auth()->user()->profile?->rank; @endphp
                        <div class="flex items-center gap-3 mt-4">
                            <div class="text-4xl p-3 bg-indigo-50 border border-indigo-100 rounded-2xl">{{ $myRank[\'emoji\'] }}</div>
                            <div>
                                <h4 class="text-lg font-black text-[#1e255e] dark:text-white">{{ $myRank[\'name\'] }}</h4>
                                <p class="text-xs text-slate-450 mt-0.5">{{ auth()->user()->profile?->department }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-slate-50 dark:border-white/5">
                        <div>
                            <div class="text-[9px] text-slate-400 dark:text-slate-400 uppercase font-bold tracking-wider">Total Poin</div>
                            <div class="text-2xl font-black text-indigo-600 mt-0.5">{{ auth()->user()->profile?->points }} <span class="text-xs font-semibold text-slate-400 dark:text-slate-400">Poin</span></div>
                        </div>
                        <a href="{{ route(\'dashboard\', [\'page\' => \'verify\']) }}" wire:navigate class="h-10 w-10 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-bold flex items-center justify-center transition-colors">
                            ＋
                        </a>
                    </div>
                </div>';

$replace = '<!-- Rank & Level RPG Card (Interactive Alpine Component) -->
                <div x-data="{ showTarget: false }" 
                     @click="showTarget = !showTarget" 
                     class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[240px] transition-all duration-500 hover:shadow-md cursor-pointer relative overflow-hidden group">
                    
                    @php $myRank = auth()->user()->profile?->rank; @endphp
                    
                    <!-- Front View (Status) -->
                    <div x-show="!showTarget" x-transition.opacity.duration.300ms class="flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-widest">Level Lencana RPG</div>
                                <div class="text-[10px] font-extrabold text-indigo-500 bg-indigo-50 dark:bg-white/5 px-2 py-1 rounded-md">Poin Aktif: {{ $myRank[\'active_points\'] }}</div>
                            </div>
                            <div class="flex items-center gap-3 mt-4">
                                <div class="text-4xl p-3 bg-indigo-50 dark:bg-[#1e1f22] border border-indigo-100 dark:border-white/10 rounded-2xl group-hover:scale-110 transition-transform duration-300">{{ $myRank[\'emoji\'] }}</div>
                                <div>
                                    <h4 class="text-lg font-black text-[#1e255e] dark:text-white">{{ $myRank[\'name\'] }}</h4>
                                    <p class="text-xs text-slate-450 mt-0.5">{{ auth()->user()->profile?->department }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-slate-50 dark:border-white/5 mt-4">
                            <div>
                                <div class="text-[9px] text-slate-400 dark:text-slate-400 uppercase font-bold tracking-wider">Poin Total Seumur Hidup</div>
                                <div class="text-2xl font-black text-slate-700 dark:text-slate-200 mt-0.5">{{ auth()->user()->profile?->accumulated_points }} <span class="text-xs font-semibold text-slate-400 dark:text-slate-400">Poin</span></div>
                            </div>
                            <div class="h-10 w-10 rounded-xl bg-indigo-50 dark:bg-white/5 text-indigo-600 dark:text-indigo-400 flex items-center justify-center transition-colors group-hover:bg-indigo-100">
                                ➔
                            </div>
                        </div>
                    </div>

                    <!-- Back View (Target & Progress) -->
                    <div x-show="showTarget" x-cloak x-transition.opacity.duration.300ms class="flex-1 flex flex-col justify-between absolute inset-0 bg-indigo-650 dark:bg-[#1e1f22] text-white p-7 z-10">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-[10px] font-bold text-indigo-200 dark:text-slate-400 uppercase tracking-widest">Target Tahun Ini</div>
                                <button @click.stop="showTarget = false" class="text-white bg-white/20 hover:bg-white/30 rounded-full w-6 h-6 flex items-center justify-center text-xs">✕</button>
                            </div>
                            
                            @if($myRank[\'next_rank\'])
                                <h4 class="text-xl font-black mb-1">Kejar {{ $myRank[\'next_rank\'] }}!</h4>
                                <p class="text-xs text-indigo-200 dark:text-slate-400 mb-6 leading-relaxed">
                                    Anda butuh <strong class="text-white">{{ $myRank[\'points_needed\'] }} Poin Aktif</strong> lagi dari portofolio sebelum masa aktif 365 hari Anda berakhir.
                                </p>
                                
                                <div class="space-y-2">
                                    <div class="flex justify-between text-xs font-bold">
                                        <span>Progres Aktif</span>
                                        <span>{{ $myRank[\'progress_percent\'] }}%</span>
                                    </div>
                                    <div class="w-full bg-indigo-900/50 dark:bg-black/50 rounded-full h-3 border border-indigo-400/30">
                                        <div class="bg-gradient-to-r from-emerald-400 to-cyan-400 h-3 rounded-full transition-all duration-1000 shadow-[0_0_10px_rgba(52,211,153,0.5)]" style="width: {{ $myRank[\'progress_percent\'] }}%"></div>
                                    </div>
                                </div>
                            @else
                                <h4 class="text-xl font-black mb-1 text-cyan-300">Level Maksimal! 💎</h4>
                                <p class="text-xs text-indigo-200 dark:text-slate-400 mb-6 leading-relaxed">
                                    Luar biasa! Anda telah mencapai puncak. Terus kumpulkan portofolio untuk mempertahankan Poin Aktif Anda di atas 50 poin setiap tahunnya.
                                </p>
                            @endif
                        </div>
                        
                        <div class="pt-4 border-t border-indigo-500/30 dark:border-white/10 mt-4 flex items-center justify-between text-[10px] text-indigo-200 dark:text-slate-400">
                            <span>Siklus Reset: <strong>{{ $myRank[\'reset_date\'] }}</strong></span>
                            <a href="{{ route(\'dashboard\', [\'page\' => \'verify\']) }}" wire:navigate class="bg-white text-indigo-650 px-3 py-1.5 rounded-lg font-bold hover:bg-indigo-50 transition-colors">
                                + Tambah Portofolio
                            </a>
                        </div>
                    </div>
                </div>';

$content = str_replace($search, $replace, $content);
file_put_contents($file, $content);
echo "Rank card updated to Alpine component.\n";
