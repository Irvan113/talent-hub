<div>
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #print-cv, #print-cv * {
                visibility: visible;
            }
            #print-cv {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                display: block !important;
            }
            aside, header, nav, main, footer, button, select, input, textarea, label {
                display: none !important;
            }
        }
        .hidden-on-screen {
            display: none;
        }
    </style>

    <!-- LEVEL UP CONGRATS MODAL -->
    @if($showLevelUpModal && $levelUpData)
        <div class="fixed inset-0 bg-[#313338]/60 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
            <div class="bg-white dark:bg-[#2b2d31] rounded-[2.5rem] p-8 max-w-md w-full border border-slate-100 dark:border-white/10 shadow-2xl relative text-center space-y-6 transform scale-100 transition-all">
                <button wire:click="$set('showLevelUpModal', false)" class="absolute top-5 right-5 text-slate-400 dark:text-slate-400 hover:text-slate-600 font-bold text-lg">✕</button>

                <div class="text-6xl animate-bounce">🎉</div>

                <div class="space-y-2">
                    <h3 class="text-2xl font-black text-[#1e255e] dark:text-white">Selamat! Level Anda Naik</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-400">Tingkat kontribusi Anda telah terverifikasi dan poin Anda meningkat.</p>
                </div>

                <div class="flex items-center justify-center gap-6 py-4 bg-slate-50 dark:bg-[#1e1f22] rounded-2xl border border-slate-100 dark:border-white/10">
                    <div class="text-center">
                        <div class="text-3xl">{{ $levelUpData['old_emoji'] }}</div>
                        <div class="text-[9px] font-bold text-slate-400 dark:text-slate-400 mt-1 uppercase">{{ $levelUpData['old_name'] }}</div>
                    </div>
                    <div class="text-slate-350 text-xl font-bold">➔</div>
                    <div class="text-center">
                        <div class="text-4xl animate-pulse">{{ $levelUpData['new_emoji'] }}</div>
                        <div class="text-[10px] font-black text-[#5e66e6] mt-1 uppercase">{{ $levelUpData['new_name'] }}</div>
                    </div>
                </div>

                <div class="text-sm font-semibold text-slate-600 dark:text-slate-200">
                    Total Poin Anda Sekarang: <span class="text-indigo-600 font-extrabold text-lg">{{ auth()->user()->profile?->points }}</span> Poin
                </div>

                <button wire:click="$set('showLevelUpModal', false)" class="w-full py-3 bg-[#5e66e6] hover:bg-indigo-700 text-white rounded-xl font-bold text-xs shadow-md shadow-indigo-650/15 transition-all">
                    Lanjutkan
                </button>
            </div>
        </div>
    @endif
    <!-- Subpage Header (Hidden on home page since it has custom header) -->
    @if($page !== 'home')
        @php
            $headerWidthClass = 'w-full';
            if ($page === 'profile') $headerWidthClass = 'max-w-4xl mx-auto';
            if ($page === 'leaderboard') $headerWidthClass = 'max-w-3xl mx-auto';
        @endphp
        <div class="{{ $headerWidthClass }} mb-6 bg-white dark:bg-[#2b2d31] border border-slate-100 dark:border-white/10 p-6 rounded-[2rem] shadow-sm flex items-center justify-between transition-all">
            <div>
                <div class="text-xs font-bold text-indigo-600 uppercase tracking-widest">University Talent Hub</div>
                <h2 class="text-2xl font-extrabold text-slate-800 dark:text-slate-50 mt-1 capitalize">{{ $page }} Portal</h2>
            </div>
            @if(!auth()->user()->isAdmin())
            <div class="text-xs font-bold text-slate-400 dark:text-slate-400 bg-slate-50 dark:bg-[#1e1f22] px-3.5 py-1.5 rounded-full border border-slate-100 dark:border-white/10">
                Poin: <span class="text-indigo-600 font-extrabold">{{ auth()->user()->profile?->points ?? 0 }}</span>
            </div>
            @endif
        </div>
    @endif

    <!-- --------------------------------------------------------------------------------------------------- -->
    <!-- HOME PAGE (THE CORE DATABERRY CLONE) -->
    <!-- --------------------------------------------------------------------------------------------------- -->
    @if($page === 'home')
        <!-- Header Greetings -->
        <div class="mb-8">
            <p class="text-slate-400 dark:text-slate-400 text-sm font-medium">Hello {{ auth()->user()->name }}, Welcome back</p>
            <h2 class="text-3xl font-extrabold text-[#1e255e] dark:text-white mt-1">Your Dashboard is updated</h2>
        </div>

        @if(auth()->user()->isAdmin())
            <!-- ADMIN DASHBOARD WIDGETS -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Large Stats Widget (Latest uploads equivalent) -->
                <div class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[220px] transition-all duration-300 hover:shadow-md">
                    <div>
                        <div class="text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Talent Management</div>
                        <h4 class="text-lg font-extrabold text-[#1e255e] dark:text-white mt-3">Direktori Talenta Kampus</h4>
                        <p class="text-xs text-slate-400 dark:text-slate-400 mt-2 leading-relaxed">Kelola {{ $totalStudents }} data mahasiswa yang sudah terdaftar dalam ekosistem.</p>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-slate-50 dark:border-white/5">
                        <span class="text-2xl font-black text-indigo-600">{{ $totalStudents }} <span class="text-xs font-medium text-slate-400 dark:text-slate-400">Mahasiswa</span></span>
                        <a href="{{ route('dashboard', ['page' => 'verify']) }}" wire:navigate class="h-10 w-10 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-bold flex items-center justify-center transition-colors">
                            ➔
                        </a>
                    </div>
                </div>

                <!-- Small Grid Widgets (Middle Section) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Widget A -->
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                        <div class="h-10 w-10 rounded-xl bg-indigo-500/10 text-indigo-600 flex items-center justify-center text-lg">📂</div>
                        <div class="mt-4">
                            <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Opportunities</div>
                            <div class="text-2xl font-extrabold text-[#1e255e] dark:text-white mt-1">{{ $totalOpportunities }} Loker</div>
                        </div>
                    </div>

                    <!-- Widget B -->
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                        <div class="h-10 w-10 rounded-xl bg-rose-500/10 text-rose-600 flex items-center justify-center text-lg">🛡️</div>
                        <div class="mt-4">
                            <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Pending Review</div>
                            <div class="text-2xl font-extrabold text-[#1e255e] dark:text-white mt-1">{{ count($pendingSubmissions) + count($pendingSkills) }} Berkas</div>
                        </div>
                    </div>
                </div>

                <!-- Small Grid Widgets (Right Section) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Widget C: Jumlah Skill -->
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                        <div class="h-10 w-10 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center text-lg">🎯</div>
                        <div class="mt-4">
                            <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Jumlah Skill</div>
                            <div class="text-2xl font-extrabold text-[#1e255e] dark:text-white mt-1">{{ $totalSkills }} Skill</div>
                        </div>
                    </div>

                    <!-- Widget D: Project Mahasiswa -->
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                        <div class="h-10 w-10 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-lg">🏆</div>
                        <div class="mt-4">
                            <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Project Mahasiswa</div>
                            <div class="text-2xl font-extrabold text-[#1e255e] dark:text-white mt-1">{{ $totalApprovedSubmissions }} Project</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DIRECTORY & CHART GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Directory (2/3 width) -->
                <div class="lg:col-span-2 p-7 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10">
                    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white">Daftar Kompetensi Talenta Mahasiswa</h3>
                        
                        <div class="flex flex-wrap gap-3">
                            <input type="text" wire:model.live.debounce.300ms="searchStudent" placeholder="Cari nama atau NIM..." 
                                class="rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-2.5 text-xs text-slate-800 dark:text-slate-50 focus:border-indigo-550 focus:ring-0 w-48">
                            <select wire:model.live="filterSkill" 
                                class="rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-2.5 text-xs text-slate-800 dark:text-slate-50 focus:border-indigo-550 focus:ring-0">
                                <option value="">-- Semua Skill --</option>
                                @foreach($skillsList as $sk)
                                    <option value="{{ $sk->id }}">{{ $sk->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-500 dark:text-slate-300">
                            <thead class="text-xs text-slate-400 dark:text-slate-400 uppercase border-b border-slate-100 dark:border-white/10">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Mahasiswa</th>
                                    <th scope="col" class="px-6 py-3">Program Studi</th>
                                    <th scope="col" class="px-6 py-3">Lencana Level</th>
                                    <th scope="col" class="px-6 py-3">Skill Terverifikasi</th>
                                    <th scope="col" class="px-6 py-3 text-center">Total Poin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($students as $st)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 font-medium text-slate-850">
                                            <div class="font-extrabold text-sm text-[#1e255e] dark:text-white">{{ $st->user->name }}</div>
                                            <div class="text-[10px] text-slate-400 dark:text-slate-400 mt-0.5">NIM: {{ $st->nim ?: '-' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-xs font-semibold text-slate-650">{{ $st->department ?: '-' }}</td>
                                        <td class="px-6 py-4">
                                            @php $rank = $st->rank; @endphp
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold border {{ $rank['class'] }}">
                                                <span>{{ $rank['emoji'] }}</span>
                                                <span>{{ $rank['name'] }}</span>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-wrap gap-1">
                                                @forelse($st->skills()->wherePivot('status', 'approved')->get() as $s)
                                                    <span class="bg-emerald-500/10 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-full border border-emerald-500/25">
                                                        {{ $s->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-xs text-slate-400 dark:text-slate-400 italic">Belum ada skill</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center font-black text-indigo-600 text-base">
                                            {{ $st->points }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-6 text-center text-slate-400 dark:text-slate-400 italic">Tidak ada mahasiswa ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Skill Distribution Chart (1/3 width) -->
                <div class="lg:col-span-1 p-7 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#1e255e] dark:text-white mb-2">Sebaran Keahlian Mahasiswa</h3>
                        <p class="text-xs text-slate-400 dark:text-slate-400 mb-6">Distribusi kompetensi mahasiswa berdasarkan skill terverifikasi oleh kampus.</p>
                        
                        <div class="relative h-64 mt-4">
                            <canvas id="skillBarChart"></canvas>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-slate-50 dark:border-white/5 text-[10px] text-slate-400 dark:text-slate-400 text-center font-semibold mt-6">
                        Sistem Pemetaan Talenta Otomatis
                    </div>
                </div>
            </div>
        @else
            <!-- STUDENT DASHBOARD WIDGETS -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Rank & Level RPG Card (Interactive Alpine Component) -->
                <div x-data="{ showTarget: false }" 
                     @click="showTarget = !showTarget" 
                     class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[240px] transition-all duration-500 hover:shadow-md cursor-pointer relative overflow-hidden group">
                    
                    @php $myRank = auth()->user()->profile?->rank; @endphp
                    
                    <!-- Front View (Status) -->
                    <div x-show="!showTarget" x-transition.opacity.duration.300ms class="flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-widest">Level Lencana RPG</div>
                                <div class="text-[10px] font-extrabold text-indigo-500 bg-indigo-50 dark:bg-white/5 px-2 py-1 rounded-md">Poin Aktif: {{ $myRank['active_points'] }}</div>
                            </div>
                            <div class="flex items-center gap-3 mt-4">
                                <div class="text-4xl p-3 bg-indigo-50 dark:bg-[#1e1f22] border border-indigo-100 dark:border-white/10 rounded-2xl group-hover:scale-110 transition-transform duration-300">{{ $myRank['emoji'] }}</div>
                                <div>
                                    <h4 class="text-lg font-black text-[#1e255e] dark:text-white">{{ $myRank['name'] }}</h4>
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
                    <div x-show="showTarget" x-cloak x-transition.opacity.duration.300ms class="flex-1 flex flex-col justify-between absolute inset-0 bg-indigo-650 dark:bg-[#1e1f22] text-white p-6 z-10 overflow-y-auto custom-scrollbar">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <div class="text-[10px] font-bold text-indigo-200 dark:text-slate-400 uppercase tracking-widest">Target Tahun Ini</div>
                                <button @click.stop="showTarget = false" class="text-white bg-white/20 hover:bg-white/30 rounded-full w-6 h-6 flex items-center justify-center text-xs">✕</button>
                            </div>
                            
                            @if($myRank['next_rank'])
                                <h4 class="text-xl font-black mb-1">Kejar {{ $myRank['next_rank'] }}!</h4>
                                <p class="text-[11px] text-indigo-200 dark:text-slate-400 mb-4 leading-relaxed">
                                    Butuh <strong class="text-white">{{ $myRank['points_needed'] }} Poin Aktif</strong> lagi dari portofolio sebelum masa aktif Anda berakhir.
                                </p>
                                
                                <div class="space-y-1.5 mb-4">
                                    <div class="flex justify-between text-[11px] font-bold">
                                        <span>Progres Aktif</span>
                                        <span>{{ $myRank['active_points'] }}/{{ $myRank['target_points'] }} Poin</span>
                                    </div>
                                    <div class="w-full bg-indigo-900/50 dark:bg-black/50 rounded-full h-4 min-h-[16px] border border-indigo-400/30 overflow-hidden relative">
                                        <div class="bg-gradient-to-r from-emerald-400 to-cyan-400 h-full min-h-[16px] rounded-full transition-all duration-1000 shadow-[0_0_10px_rgba(52,211,153,0.5)] absolute left-0 top-0" style="width: {{ $myRank['progress_percent'] }}%"></div>
                                    </div>
                                </div>
                            @else
                                <h4 class="text-xl font-black mb-1 text-cyan-300">Level Maksimal! 💎</h4>
                                <p class="text-[11px] text-indigo-200 dark:text-slate-400 mb-4 leading-relaxed">
                                    Luar biasa! Anda telah mencapai puncak. Terus kumpulkan portofolio untuk mempertahankan Poin Aktif Anda di atas 50 poin setiap tahunnya.
                                </p>
                            @endif
                        </div>
                        
                        <div class="mt-auto pt-2">
                            <a href="{{ route('dashboard', ['page' => 'verify']) }}" wire:navigate class="w-full bg-white text-indigo-650 px-3 py-2.5 rounded-xl font-black hover:bg-indigo-50 transition-colors flex items-center justify-center gap-2 shadow-lg mb-3">
                                <span>+</span> Tambah Portofolio
                            </a>
                            <div class="text-center text-[9px] text-indigo-200 dark:text-slate-400">
                                Siklus Reset: Hari <strong>{{ $myRank['days_elapsed'] }}/{{ $myRank['total_days'] }}</strong> (31 Jul)
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Small Grid Stats (Middle Section) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Total Opportunities -->
                    <a href="{{ route('dashboard', ['page' => 'opportunities']) }}" wire:navigate class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between transition-all duration-300 hover:shadow-md hover:border-indigo-200 dark:hover:border-indigo-500/30 group cursor-pointer block">
                        <div class="flex justify-between items-center">
                            <div class="h-10 w-10 rounded-xl bg-indigo-500/10 text-indigo-600 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">📂</div>
                            <div class="h-8 w-8 rounded-full bg-indigo-50 dark:bg-white/5 text-indigo-600 dark:text-indigo-400 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:translate-x-1">➔</div>
                        </div>
                        <div class="mt-4">
                            <div class="text-[9px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Lowongan Kampus</div>
                            <div class="text-2xl font-extrabold text-[#1e255e] dark:text-white mt-1">{{ $totalOpportunities }} Proyek</div>
                        </div>
                    </a>

                    <!-- Pending submissions -->
                    <a href="{{ route('dashboard', ['page' => 'verify']) }}" wire:navigate class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between transition-all duration-300 hover:shadow-md hover:border-amber-200 dark:hover:border-amber-500/30 group cursor-pointer block">
                        <div class="flex justify-between items-center">
                            <div class="h-10 w-10 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">📤</div>
                            <div class="h-8 w-8 rounded-full bg-amber-50 dark:bg-white/5 text-amber-600 dark:text-amber-400 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:translate-x-1">➔</div>
                        </div>
                        <div class="mt-4">
                            <div class="text-[9px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Berkas Pending</div>
                            <div class="text-2xl font-extrabold text-[#1e255e] dark:text-white mt-1">
                                {{ $mySubmissions->where('status', 'pending')->count() }} Berkas
                            </div>
                        </div>
                    </a>
                </div>

                </div>
            
            
            <!-- AI CAREER ADVISOR BANNER -->
            <div class="mb-8 p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 transition-all duration-300 hover:shadow-md relative overflow-hidden">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-indigo-50 dark:bg-white/5 flex items-center justify-center text-lg shadow-sm border border-indigo-100 dark:border-white/10">✨</div>
                        <div>
                            <h4 class="text-sm font-extrabold text-[#1e255e] dark:text-white uppercase tracking-wider">Talent Hub AI Career Advisor</h4>
                            <p class="text-[10px] text-slate-400 dark:text-slate-400 font-medium mt-0.5">Gemini 1.5 Flash - Panduan karir personal Anda</p>
                        </div>
                    </div>
                    <button wire:click="generateAiRecommendation" 
                        class="text-xs font-bold px-4 py-2.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 rounded-xl transition-colors border border-indigo-100 dark:border-white/10 shadow-sm flex items-center gap-2" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                        <span wire:loading.remove wire:target="generateAiRecommendation">Tanya AI Sekarang</span>
                        <span wire:loading wire:target="generateAiRecommendation">Sedang Memikirkan...</span>
                    </button>
                </div>
                
                <div class="mt-5 text-sm text-slate-650 dark:text-slate-300 leading-relaxed" wire:loading.class="hidden" wire:target="generateAiRecommendation">
                    @if($aiRecommendationText)
                        <div class="prose prose-sm md:prose-base dark:prose-invert max-w-none text-left">
                            {!! Str::markdown($aiRecommendationText) !!}
                        </div>
                    @else
                        <p class="italic text-slate-400 dark:text-slate-500 py-6 text-center text-xs">Klik tombol "Tanya AI Sekarang" di sudut kanan atas untuk mendapatkan panduan karir eksklusif yang disesuaikan dengan riwayat Anda.</p>
                    @endif
                </div>

                <!-- LOADING SCREEN -->
                <div wire:loading.flex wire:target="generateAiRecommendation" class="flex-col items-center justify-center py-12 text-center">
                    <div class="relative w-16 h-16 mx-auto mb-4">
                        <svg class="animate-spin w-full h-full text-indigo-100 dark:text-white/10" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="10"/>
                        </svg>
                        <svg class="animate-spin absolute top-0 left-0 w-full h-full text-indigo-600 dark:text-indigo-400" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="animation-direction: reverse; animation-duration: 1.5s;">
                            <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="10" stroke-dasharray="100 180" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <span class="font-extrabold text-[#1e255e] dark:text-white text-lg block">Gemini AI sedang menganalisis data Anda...</span>
                    <span class="text-slate-400 dark:text-slate-400 text-xs mt-1 block">Ini memakan waktu sekitar 3-5 detik.</span>
                </div>
            </div>

            <!-- BOTTOM AREA: TRANSACTION LIST, MATCH RATE CIRCLE, WALLET GRADIENT -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Left: Latest Updates (Submissions list) -->
                <div class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[300px]">
                    <div>
                        <h4 class="text-sm font-bold text-[#1e255e] dark:text-white mb-4">Latest updates</h4>
                        
                        <div class="space-y-3.5">
                            @forelse($mySubmissions->take(3) as $ms)
                                <div class="flex items-center justify-between pb-3.5 border-b border-slate-50 dark:border-white/5 last:border-0 last:pb-0">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 rounded-xl bg-indigo-50 flex items-center justify-center text-base">
                                            @if($ms->type === 'juara_kompetisi') 🏆 @elseif(str_contains($ms->type, 'sertifikat')) 📜 @else 💻 @endif
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-xs text-[#1e255e] dark:text-white truncate max-w-[120px]">{{ $ms->title }}</div>
                                            <div class="text-[9px] text-slate-400 dark:text-slate-400 mt-0.5">{{ App\Models\Submission::getReadableType($ms->type) }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        @if($ms->status === 'approved')
                                            <span class="text-xs font-black text-emerald-600">+{{ $ms->points_awarded }} Poin</span>
                                        @elseif($ms->status === 'pending')
                                            <span class="text-[9px] font-bold text-amber-500 bg-amber-50 px-2 py-0.5 rounded-full">Review</span>
                                        @else
                                            <span class="text-[9px] font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded-full">Ditolak</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-slate-400 dark:text-slate-400 italic py-12 text-xs">Belum ada aktivitas.</div>
                            @endforelse
                        </div>
                    </div>
                    <a href="{{ route('dashboard', ['page' => 'verify']) }}" wire:navigate class="block text-xs font-bold text-indigo-650 hover:underline text-left mt-3">
                        Lihat Riwayat Lengkap ➔
                    </a>
                </div>

                <!-- Middle: Skill Match Completion Rate (Circle progress clone) -->
                <div class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between items-center text-center min-h-[300px]">
                    @php
                        // Match index based on available opportunities
                        $opp = $opportunities->first();
                        if ($opp) {
                            $myApprovedSkills = auth()->user()->profile?->skills()->wherePivot('status', 'approved')->pluck('name')->toArray() ?? [];
                            $oppReq = $opp->requirements_skills ?: [];
                            if (count($oppReq) > 0) {
                                $matched = array_intersect(array_map('strtolower', $myApprovedSkills), array_map('strtolower', $oppReq));
                                $matchRate = round((count($matched) / count($oppReq)) * 100);
                            } else {
                                $matchRate = 100;
                            }
                        } else {
                            $matchRate = 0;
                        }
                    @endphp
                    <div class="w-full">
                        <h4 class="text-sm font-bold text-[#1e255e] dark:text-white text-left mb-2">Skill-Matching Index</h4>
                        <p class="text-[10px] text-slate-400 dark:text-slate-400 text-left">Tingkat kecocokan Anda dengan loker terpopuler:</p>
                        <p class="text-xs font-bold text-indigo-600 text-left mt-1">"{{ $opp ? $opp->title : 'Belum ada loker' }}"</p>
                    </div>

                    <!-- SVG Circular Progress Bar -->
                    <div class="relative flex items-center justify-center my-4">
                        <svg class="w-32 h-32 transform -rotate-90">
                            <!-- Background Circle -->
                            <circle cx="64" cy="64" r="50" stroke="#f1f5f9" stroke-width="12" fill="transparent" />
                            <!-- Progress Circle -->
                            <circle cx="64" cy="64" r="50" stroke="#5e66e6" stroke-width="12" fill="transparent"
                                stroke-dasharray="314"
                                stroke-dashoffset="{{ 314 - (314 * $matchRate) / 100 }}"
                                stroke-linecap="round"
                                class="transition-all duration-1000" />
                        </svg>
                        <div class="absolute flex flex-col items-center">
                            <span class="text-2xl font-black text-[#1e255e] dark:text-white">{{ $matchRate }}%</span>
                            <span class="text-[9px] text-slate-400 dark:text-slate-400 font-bold uppercase tracking-wider">Matched</span>
                        </div>
                    </div>

                    <a href="{{ route('dashboard', ['page' => 'opportunities']) }}" wire:navigate class="inline-block text-xs font-bold text-indigo-650 hover:underline">
                        Lihat Peluang Lainnya ➔
                    </a>
                </div>

                <!-- Right: Great Job Points Earned Gradient Card (Clone) -->
                @php
                    $featuredReward = $rewards->first();
                @endphp
                <div class="p-7 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-white/10 flex flex-col justify-between min-h-[300px] relative overflow-hidden transition-all duration-300 hover:shadow-md">
                    <div class="absolute -bottom-10 -right-10 opacity-10 text-9xl font-black">💎</div>
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-400">Rekomendasi Penukaran</div>
                        <h4 class="text-xl font-black mt-3 text-[#1e255e] dark:text-white">Klaim Reward Populer</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-300 mt-1 leading-relaxed">Tukarkan akumulasi poin Anda untuk klaim hadiah resmi dari kampus!</p>
                    </div>

                    @if($featuredReward)
                        <div class="my-4 bg-slate-50 dark:bg-white/5 border border-slate-100 dark:border-white/10 p-4 rounded-2xl">
                            <div class="text-[10px] font-bold uppercase text-indigo-500 dark:text-indigo-400">Hadiah Unggulan:</div>
                            <div class="text-base font-extrabold mt-1 text-[#1e255e] dark:text-white truncate">{{ $featuredReward->title }}</div>
                            <div class="text-lg font-black mt-1 text-indigo-650">{{ $featuredReward->points_required }} <span class="text-xs font-normal text-slate-500">Poin</span></div>
                        </div>
                    @else
                        <div class="my-4 bg-slate-50 dark:bg-white/5 p-4 rounded-2xl border border-slate-100 dark:border-white/10 text-xs text-slate-500 dark:text-slate-400 italic text-center">Belum ada reward terdaftar.</div>
                    @endif

                    <a href="{{ route('dashboard', ['page' => 'rewards']) }}" wire:navigate class="block w-full py-2.5 bg-indigo-50 dark:bg-white/5 text-center text-indigo-600 dark:text-white rounded-xl font-bold text-xs hover:bg-indigo-100 dark:hover:bg-white/10 transition-colors border border-indigo-100 dark:border-white/10">
                        Buka Katalog Hadiah
                    </a>
                </div>
            </div>
        @endif
    @endif

    <!-- --------------------------------------------------------------------------------------------------- -->
    <!-- VERIFY PAGE -->
    <!-- --------------------------------------------------------------------------------------------------- -->
    @if($page === 'verify')
        @if(auth()->user()->isAdmin())
            <div class="space-y-8">
                <!-- Verification List -->
                <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm">
                    <h3 class="text-lg font-extrabold text-[#1e255e] dark:text-white mb-6">Verifikasi Pengajuan (Sertifikat / Portofolio)</h3>
                    
                    

                    <div class="overflow-x-auto overflow-hidden rounded-xl border border-slate-100 dark:border-white/10">
                        <table class="w-full text-sm text-left text-slate-500 dark:text-slate-300">
                            <thead class="text-xs text-slate-400 dark:text-slate-400 uppercase bg-slate-50 dark:bg-[#1e1f22]">
                                <tr>
                                    <th scope="col" class="px-6 py-4">Mahasiswa</th>
                                    <th scope="col" class="px-6 py-4">Kategori</th>
                                    <th scope="col" class="px-6 py-4">Judul & Bukti</th>
                                    <th scope="col" class="px-6 py-4 text-center">Poin Lomba</th>
                                    <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($pendingSubmissions as $sub)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 font-medium text-slate-850">
                                            <div class="font-extrabold text-sm text-[#1e255e] dark:text-white">{{ $sub->studentProfile->user->name }}</div>
                                            <div class="text-[10px] text-slate-400 dark:text-slate-400 mt-0.5">NIM: {{ $sub->studentProfile->nim }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-indigo-500/10 text-indigo-700 text-[10px] font-bold px-3 py-1 rounded-full border border-indigo-500/20">
                                                {{ App\Models\Submission::getReadableType($sub->type) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-extrabold text-slate-800 dark:text-slate-50 text-sm">{{ $sub->title }}</div>
                                            <div class="text-xs text-slate-400 dark:text-slate-400 mt-1 leading-relaxed">{{ $sub->description }}</div>
                                            @if($sub->proof_file_path)
                                                <a href="{{ Storage::url($sub->proof_file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-indigo-650 hover:underline text-xs font-bold mt-2">
                                                    📄 Lihat Bukti Dokumen
                                                </a>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center font-black text-emerald-600">
                                            +{{ App\Models\Submission::getPointsForType($sub->type) }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex gap-2 justify-center">
                                                <button wire:click="approveSubmission({{ $sub->id }})" class="px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                                                    Approve
                                                </button>
                                                <button wire:click="rejectSubmission({{ $sub->id }})" class="px-3 py-1.5 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-lg shadow-sm" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                                                    Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-slate-400 dark:text-slate-400 italic">Tidak ada pengajuan pending.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Skill Claims Verification -->
                <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm">
                    <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6">Verifikasi Pengajuan Skill Mahasiswa</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($pendingSkills as $ps)
                            <div class="flex items-center justify-between p-5 bg-slate-50 dark:bg-[#1e1f22] rounded-2xl border border-slate-100 dark:border-white/10">
                                <div>
                                    <div class="font-extrabold text-[#1e255e] dark:text-white text-sm">{{ $ps->studentProfile->user->name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-300 mt-1">Mengajukan skill <span class="font-bold text-indigo-600">"{{ $ps->skill->name }}"</span></div>
                                </div>
                                <div class="flex gap-2">
                                    <button wire:click="approveSkill({{ $ps->student_profile_id }}, {{ $ps->skill_id }})" class="px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">Setujui</button>
                                    <button wire:click="rejectSkill({{ $ps->student_profile_id }}, {{ $ps->skill_id }})" class="px-3 py-1.5 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-lg shadow-sm" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">Tolak</button>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-2 text-center text-slate-400 dark:text-slate-400 italic py-2 text-sm">Tidak ada klaim skill pending.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        @else
            <!-- STUDENT SUBMIT FORMS -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Submit Form -->
                <div class="lg:col-span-1">
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm space-y-4">
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-4">Ajukan Bukti Kegiatan</h3>
                        
                        

                        <form wire:submit="submitProof" class="space-y-4">
                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Kategori Kegiatan</label>
                                <select wire:model="subType" class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50">
                                    @foreach(App\Models\Submission::POINTS_MAPPING as $type => $pt)
                                        <option value="{{ $type }}">{{ App\Models\Submission::getReadableType($type) }} (+{{ $pt }} Poin)</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Klaim Keahlian (Opsional)</label>
                                <select wire:model="subSkillId" class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50">
                                    <option value="">-- Tidak ada (Hanya ajukan poin) --</option>
                                    @foreach($skillsList as $sk)
                                        <option value="{{ $sk->id }}">{{ $sk->name }}</option>
                                    @endforeach
                                </select>
                                <p class="text-[9px] text-slate-400 mt-1">Pilih keahlian jika kegiatan ini merupakan bukti keahlian Anda.</p>
                            </div>

                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Judul Prestasi/Kegiatan</label>
                                <input type="text" wire:model="subTitle" required placeholder="Contoh: Sertifikasi Junior Developer" class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50">
                            </div>

                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Deskripsi Singkat</label>
                                <textarea wire:model="subDescription" rows="3" placeholder="Tulis rincian pencapaian Anda..." class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50"></textarea>
                            </div>

                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Dokumen Bukti (PDF/JPG/PNG)</label>
                                <input type="file" wire:model="subProofFile" required class="w-full text-xs text-slate-500 dark:text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700">
                                @error('subProofFile') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit" class="w-full px-5 py-3 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-500/10 transition-colors" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                                Kirim Pengajuan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- History -->
                <div class="lg:col-span-2">
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm">
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6">Riwayat Pengajuan Poin Anda</h3>
                        
                        <div class="overflow-x-auto rounded-xl border border-slate-50 dark:border-white/5">
                            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-300">
                                <thead class="text-xs text-slate-400 dark:text-slate-400 uppercase bg-slate-50 dark:bg-[#1e1f22]">
                                    <tr>
                                        <th scope="col" class="px-6 py-4">Judul / Kegiatan</th>
                                        <th scope="col" class="px-6 py-4">Kategori</th>
                                        <th scope="col" class="px-6 py-4 text-center">Status</th>
                                        <th scope="col" class="px-6 py-4 text-center">Poin</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($mySubmissions as $mySub)
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-6 py-4 font-medium text-[#1e255e] dark:text-white">
                                                <div class="font-extrabold text-sm">{{ $mySub->title }}</div>
                                                <div class="text-xs text-slate-400 dark:text-slate-400 mt-1 leading-relaxed">{{ $mySub->description }}</div>
                                            </td>
                                            <td class="px-6 py-4 font-bold text-slate-700 dark:text-slate-100 text-xs">
                                                {{ App\Models\Submission::getReadableType($mySub->type) }}
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if($mySub->status === 'approved')
                                                    <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-100">Disetujui</span>
                                                @elseif($mySub->status === 'pending')
                                                    <span class="bg-amber-50 text-amber-700 text-xs font-bold px-3 py-1 rounded-full border border-amber-100">Review</span>
                                                @else
                                                    <span class="bg-rose-50 text-rose-700 text-xs font-bold px-3 py-1 rounded-full border border-rose-100">Ditolak</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center font-black text-[#5e66e6] text-base">
                                                +{{ $mySub->points_awarded }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-slate-400 dark:text-slate-400 italic">Belum ada pengajuan kegiatan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 px-2">{{ $pendingSubmissions->links() }}</div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- --------------------------------------------------------------------------------------------------- -->
    <!-- LEADERBOARD PAGE -->
    <!-- --------------------------------------------------------------------------------------------------- -->
    @if($page === 'leaderboard')
        <div class="p-8 bg-white dark:bg-[#2b2d31] rounded-[2.5rem] border border-slate-100 dark:border-white/10 shadow-sm max-w-3xl mx-auto">
            <div class="text-center mb-8">
                <h3 class="text-2xl font-black text-[#1e255e] dark:text-white flex items-center justify-center gap-2">
                    <span>🏆</span> Leaderboard Talenta Kampus
                </h3>
                <p class="text-sm text-slate-450 mt-1">Daftar mahasiswa teraktif dengan perolehan prestasi & poin terbanyak semester ini.</p>
            </div>

            <div class="space-y-4">
                @foreach($leaderboard as $index => $lb)
                    @php $rank = $lb->rank; @endphp
                    <div class="flex items-center justify-between p-5 rounded-2xl border transition-all duration-300 hover-lift {{ $lb->user_id === auth()->id() ? 'border-indigo-500 bg-indigo-50/40 shadow-md shadow-indigo-500/10' : 'border-slate-200 bg-white dark:bg-[#2b2d31] shadow-sm hover:shadow-md hover:border-indigo-200' }}">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center justify-center font-black text-sm h-9 w-9 rounded-xl shadow-sm {{ $index == 0 ? 'bg-gradient-to-br from-amber-300 to-amber-500 text-white ring-2 ring-amber-300/20' : ($index == 1 ? 'bg-gradient-to-br from-slate-350 to-slate-400 text-white ring-2 ring-slate-300/20' : ($index == 2 ? 'bg-gradient-to-br from-orange-350 to-orange-400 text-white ring-2 ring-orange-300/20' : 'bg-white dark:bg-[#2b2d31] border border-slate-100 dark:border-white/10 text-slate-500')) }}">
                                @if($index == 0) 🥇 @elseif($index == 1) 🥈 @elseif($index == 2) 🥉 @else {{ $index + 1 }} @endif
                            </div>
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <div class="font-extrabold text-[#1e255e] dark:text-white text-sm">{{ $lb->user->name }}</div>
                                    <span class="text-[9px] font-bold px-2 py-0.5 rounded-full border {{ $rank['class'] }}">
                                        {{ $rank['emoji'] }} {{ $rank['name'] }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-400 dark:text-slate-400 mt-1">{{ $lb->department }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="font-black text-2xl text-gradient-primary">{{ $lb->accumulated_points }}</div>
                            <div class="text-[9px] text-slate-450 font-bold uppercase tracking-wider">Poin</div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $leaderboard->links() }}</div>
        </div>
    @endif

    <!-- --------------------------------------------------------------------------------------------------- -->
    <!-- REWARDS PAGE -->
    <!-- --------------------------------------------------------------------------------------------------- -->
    @if($page === 'rewards')
        @if(auth()->user()->isAdmin())
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Add Reward -->
                <div class="lg:col-span-1">
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm">
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6 pb-2 border-b border-slate-50 dark:border-white/5">
                            {{ $editingReward ? '📝 Edit Hadiah' : '🎁 Tambah Hadiah Baru' }}
                        </h3>
                        
                        

                        <form wire:submit="saveReward" class="space-y-4">
                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase">Nama Hadiah</label>
                                <input type="text" wire:model="rewardTitle" required class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50">
                            </div>
                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase">Deskripsi Hadiah</label>
                                <textarea wire:model="rewardDescription" rows="3" class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase">Poin</label>
                                    <input type="number" wire:model="rewardPointsRequired" required class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50">
                                </div>
                                <div>
                                    <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase">Stok</label>
                                    <input type="number" wire:model="rewardStock" required class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50">
                                </div>
                            </div>

                            <div class="flex gap-2 pt-2">
                                <button type="submit" class="flex-1 px-4 py-3 text-sm font-bold text-white bg-indigo-650 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-650/10" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                                    {{ $editingReward ? 'Update Hadiah' : 'Simpan Hadiah' }}
                                </button>
                                @if($editingReward)
                                    <button type="button" wire:click="resetRewardForm" class="px-4 py-3 text-sm font-bold text-slate-700 dark:text-slate-100 bg-white dark:bg-[#2b2d31] border border-slate-200 dark:border-white/10 hover:bg-slate-55 rounded-xl">
                                        Batal
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Claims & Catalog list -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm">
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6">Pengajuan Klaim Hadiah</h3>
                        
                        

                        <div class="overflow-x-auto rounded-xl border border-slate-100 dark:border-white/10">
                            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-300">
                                <thead class="text-xs text-slate-400 dark:text-slate-400 uppercase bg-slate-50 dark:bg-[#1e1f22]">
                                    <tr>
                                        <th scope="col" class="px-6 py-4">Mahasiswa</th>
                                        <th scope="col" class="px-6 py-4">Hadiah yang Diklaim</th>
                                        <th scope="col" class="px-6 py-4 text-center">Status</th>
                                        <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($allClaims as $claim)
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-6 py-4 font-medium text-slate-850">
                                                <div class="font-extrabold text-sm text-[#1e255e] dark:text-white">{{ $claim->studentProfile->user->name }}</div>
                                                <div class="text-[10px] text-slate-400 dark:text-slate-400 mt-0.5">NIM: {{ $claim->studentProfile->nim }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="font-extrabold text-slate-800 dark:text-slate-50 text-sm">{{ $claim->reward->title }}</div>
                                                <div class="text-xs text-slate-450 mt-1">Dibutuhkan: {{ $claim->reward->points_required }} Poin</div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if($claim->status === 'claimed')
                                                    <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-100">Selesai</span>
                                                @else
                                                    <span class="bg-amber-50 text-amber-700 text-xs font-bold px-3 py-1 rounded-full border border-amber-100">Menunggu</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if($claim->status === 'pending')
                                                    <button wire:click="markClaimGiven({{ $claim->id }})" class="px-3.5 py-1.5 text-xs font-bold text-white bg-indigo-650 hover:bg-indigo-700 rounded-lg" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                                                        Serahkan
                                                    </button>
                                                @else
                                                    <span class="text-xs text-slate-400 dark:text-slate-400 italic">Selesai</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-6 text-center text-slate-400 dark:text-slate-400 italic">Belum ada klaim terdaftar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 px-2">{{ $pendingSkills->links() }}</div>
                    </div>

                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm">
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6">Katalog Hadiah Aktif</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($rewards as $rw)
                                <div class="p-4 border border-slate-100 dark:border-white/10 rounded-xl bg-slate-50 dark:bg-[#1e1f22] flex justify-between items-start transition-all duration-300 hover-lift">
                                    <div>
                                        <h4 class="font-extrabold text-slate-800 dark:text-slate-50 text-sm">{{ $rw->title }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-300 mt-1 leading-relaxed">{{ $rw->description }}</p>
                                        <div class="text-[10px] mt-3 font-bold flex items-center gap-2">
                                            <span class="text-indigo-650">{{ $rw->points_required }} Poin</span>
                                            <span class="text-slate-300">|</span>
                                            <span class="text-slate-500 dark:text-slate-300">Stok: {{ $rw->stock }}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-1.5 ms-2">
                                        <button wire:click="editReward({{ $rw->id }})" class="px-2.5 py-1 text-[9px] font-bold text-white bg-indigo-500 hover:bg-indigo-600 rounded">Edit</button>
                                        <button wire:click="deleteReward({{ $rw->id }})" class="px-2.5 py-1 text-[9px] font-bold text-white bg-rose-500 hover:bg-rose-600 rounded">Hapus</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- STUDENT CATALOG -->
            <div class="mb-6 p-4 rounded-xl bg-indigo-500/10 text-[#5e66e6] flex items-center justify-between border border-indigo-500/20">
                <span class="text-sm font-semibold">Poin dompet Anda yang tersedia:</span>
                <span class="text-xl font-black">{{ auth()->user()->profile?->points }} Poin</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($rewards as $rw)
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm flex flex-col justify-between transition-all duration-300 hover-lift">
                        <div>
                            <h3 class="text-base font-extrabold text-[#1e255e] dark:text-white">{{ $rw->title }}</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-300 mt-2 min-h-[50px] leading-relaxed">{{ $rw->description }}</p>
                            
                            <div class="mt-6 flex items-center justify-between border-t border-slate-50 dark:border-white/5 pt-4">
                                <div>
                                    <div class="text-[9px] text-slate-400 dark:text-slate-400 font-bold uppercase tracking-wider">Harga Poin</div>
                                    <div class="text-xl font-black text-indigo-650 mt-0.5">{{ $rw->points_required }} <span class="text-xs font-normal">Poin</span></div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[9px] text-slate-400 dark:text-slate-400 font-bold uppercase tracking-wider">Sisa Stok</div>
                                    <div class="text-sm font-bold text-slate-700 dark:text-slate-100 mt-1">{{ $rw->stock }} unit</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            

                            <button wire:click="claimReward({{ $rw->id }})" 
                                wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed"
                                @if(auth()->user()->profile?->points < $rw->points_required || $rw->stock <= 0) disabled @endif
                                class="w-full px-4 py-3 text-xs font-bold rounded-xl text-center transition-all duration-300
 {{ (auth()->user()->profile?->points >= $rw->points_required && $rw->stock > 0) 
 ? 'bg-[#5e66e6] hover:bg-indigo-700 text-white shadow-md shadow-indigo-650/15 hover-lift' : 'bg-slate-100 dark:bg-white/5 text-slate-400 dark:text-slate-500 cursor-not-allowed' }}">
                                Klaim Hadiah
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-slate-400 dark:text-slate-400 italic py-12">Belum ada reward terdaftar dalam katalog.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $rewards->links() }}</div>
        @endif
    @endif

    <!-- --------------------------------------------------------------------------------------------------- -->
    <!-- PROFILE PAGE -->
    <!-- --------------------------------------------------------------------------------------------------- -->
    @if($page === 'profile')
        <form wire:submit="updateProfile" class="max-w-4xl mx-auto space-y-6">
            <div class="p-8 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10">
                <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6">Kelola Profil Profesional</h3>
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="col-span-1 md:col-span-2">
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Nama Lengkap</label>
                            <input type="text" wire:model="name" class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50 focus:border-indigo-500 focus:ring-0">
                        </div>
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">NIM</label>
                            <input type="text" wire:model="nim" class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50 focus:border-indigo-500 focus:ring-0">
                        </div>
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Program Studi / Jurusan</label>
                            <input type="text" wire:model="department" class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50 focus:border-indigo-500 focus:ring-0">
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Bio Profesional</label>
                        <textarea wire:model="bio" rows="3" placeholder="Tuliskan minat karir atau deskripsi singkat keahlian Anda..." class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50 focus:border-indigo-500 focus:ring-0"></textarea>
                    </div>

                </div>
            </div>

            <!-- Resume & Portofolio Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Keahlian Card -->
                <div class="p-8 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10">
                    <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6">Keahlian Saya</h3>
                    <div class="flex flex-wrap gap-2">
                        @if(auth()->user()->profile)
                            @forelse(auth()->user()->profile->skills as $sk)
                                @if($sk->pivot->status === 'approved')
                                    <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-100 shadow-sm flex items-center gap-1.5">
                                        <span>✓</span> {{ $sk->name }}
                                    </span>
                                @elseif($sk->pivot->status === 'pending')
                                    <span class="px-3 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-lg border border-amber-100 shadow-sm flex items-center gap-1.5 cursor-help" title="Menunggu verifikasi admin">
                                        <span>⏳</span> {{ $sk->name }}
                                    </span>
                                @endif
                            @empty
                                <span class="text-xs text-slate-400 dark:text-slate-500 italic">Belum ada keahlian yang ditambahkan.</span>
                            @endforelse
                        @else
                            <span class="text-xs text-slate-400 dark:text-slate-500 italic">Belum ada profil.</span>
                        @endif
                    </div>
                </div>

                <!-- Portofolio Card -->
                <div class="p-8 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10">
                    <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6">Portofolio Terverifikasi</h3>
                    <div class="space-y-4">
                        @if(isset($mySubmissions) && $mySubmissions->where('status', 'approved')->count() > 0)
                            @foreach($mySubmissions->where('status', 'approved')->take(5) as $sub)
                                <div class="p-4 bg-slate-50 dark:bg-[#1e1f22] rounded-xl border border-slate-100 dark:border-white/10">
                                    <div class="font-extrabold text-[#1e255e] dark:text-white text-sm">{{ $sub->title }}</div>
                                    <div class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1">{{ App\Models\Submission::getReadableType($sub->type) }}</div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center text-slate-400 dark:text-slate-500 italic text-xs py-4">Belum ada portofolio yang disetujui.</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-4">
                <a href="{{ route('public.cv', auth()->user()->profile?->nim ?? '0') }}" target="_blank" class="px-5 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-100 bg-white dark:bg-[#2b2d31] hover:bg-slate-50 dark:hover:bg-white/5 rounded-xl border border-slate-200 dark:border-white/10 shadow-sm transition-all duration-300 flex items-center justify-center gap-2">
                    <span>📄</span> Unduh CV
                </a>

                <a href="{{ route('public.profile', auth()->user()->profile?->nim ?? '0') }}" target="_blank" class="px-5 py-2.5 text-sm font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 rounded-xl border border-emerald-200 dark:border-emerald-500/20 shadow-sm transition-all duration-300 flex items-center justify-center gap-2">
                    <span>🔗</span> Profil Publik
                </a>

                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-600/20 transition-all duration-300 flex items-center justify-center gap-2" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                    <span wire:loading.remove wire:target="updateProfile">💾 Simpan Perubahan</span>
                    <span wire:loading wire:target="updateProfile">Menyimpan...</span>
                </button>
            </div>
        </form>
    @endif

    <!-- --------------------------------------------------------------------------------------------------- -->
    <!-- OPPORTUNITIES PAGE -->
    <!-- --------------------------------------------------------------------------------------------------- -->
    @if($page === 'opportunities')
        @if(auth()->user()->isAdmin())
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Add Opportunity -->
                <div class="lg:col-span-1">
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm">
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6 pb-2 border-b border-slate-50 dark:border-white/5">
                            {{ $editingOpp ? '📝 Edit Peluang' : '💼 Posting Peluang Baru' }}
                        </h3>
                        
                        

                        <form wire:submit="saveOpp" class="space-y-4">
                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase">Judul Peluang / Proyek</label>
                                <input type="text" wire:model="oppTitle" required placeholder="Contoh: Programmer Ormawa" class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50">
                            </div>
                            <div>
                                <label class="block mb-1 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase">Deskripsi & Insentif</label>
                                <textarea wire:model="oppDescription" rows="4" placeholder="Jelaskan detail proyek..." required class="w-full rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] p-3 text-sm text-slate-800 dark:text-slate-50"></textarea>
                            </div>
                            <div>
                                <label class="block mb-2 text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase">Kebutuhan Skill</label>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($skillsList as $sk)
                                        <label class="flex items-center p-2 rounded-lg border border-slate-100 dark:border-white/10 bg-slate-50 dark:bg-[#1e1f22] cursor-pointer">
                                            <input type="checkbox" wire:model="oppSkills" value="{{ $sk->name }}" class="w-4 h-4 text-indigo-650 rounded">
                                            <span class="ms-2 text-xs text-slate-800 dark:text-slate-50">{{ $sk->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="flex gap-2 pt-2">
                                <button type="submit" class="flex-1 px-4 py-3 text-sm font-bold text-white bg-indigo-650 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-650/10" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                                    {{ $editingOpp ? 'Update Lowongan' : 'Posting Lowongan' }}
                                </button>
                                @if($editingOpp)
                                    <button type="button" wire:click="resetOppForm" class="px-4 py-3 text-sm font-bold text-slate-700 dark:text-slate-100 bg-white dark:bg-[#2b2d31] border border-slate-200 dark:border-white/10 hover:bg-slate-55 rounded-xl">
                                        Batal
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Opportunities List -->
                <div class="lg:col-span-2">
                    <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border border-slate-100 dark:border-white/10 shadow-sm">
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white mb-6">Daftar Peluang yang Diposting</h3>
                        
                        <div class="space-y-4">
                            @forelse($opportunities as $op)
                                <div class="p-5 border border-slate-100 dark:border-white/10 rounded-2xl bg-slate-50 dark:bg-[#1e1f22] flex justify-between items-start transition-all duration-300 hover-lift">
                                    <div class="space-y-2">
                                        <h4 class="font-extrabold text-base text-[#1e255e] dark:text-white">{{ $op->title }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-300 whitespace-pre-line leading-relaxed">{{ $op->description }}</p>
                                        
                                        <div class="flex flex-wrap gap-1 mt-2">
                                            @foreach($op->requirements_skills ?: [] as $reqSkill)
                                                <span class="bg-indigo-500/10 text-indigo-700 text-[9px] px-2.5 py-0.5 rounded-full font-bold border border-indigo-500/15">
                                                    {{ $reqSkill }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="flex gap-2 ms-3">
                                        <button wire:click="editOpp({{ $op->id }})" class="px-2.5 py-1 text-[9px] font-bold text-white bg-indigo-500 hover:bg-indigo-600 rounded">Edit</button>
                                        <button wire:click="deleteOpp({{ $op->id }})" class="px-2.5 py-1 text-[9px] font-bold text-white bg-rose-500 hover:bg-rose-600 rounded">Hapus</button>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-slate-400 dark:text-slate-400 italic py-12">Belum ada lowongan proyek diposting.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- STUDENT LOKER FEED -->
            <div class="space-y-8">
                <div class="text-center max-w-xl mx-auto">
                    <h3 class="text-2xl font-black text-[#1e255e] dark:text-white flex items-center justify-center gap-2">
                        <span>💼</span> Peluang Proyek & Kerja Kampus
                    </h3>
                    <p class="text-xs text-slate-450 mt-1">Daftarkan dirimu dan berkolaborasi dalam berbagai peluang proyek di universitas menggunakan skill terverifikasi Anda.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($opportunities as $op)
                        @php
                            // Match indicator & Percentage Match
                            $myApprovedSkills = auth()->user()->profile?->skills()->wherePivot('status', 'approved')->pluck('name')->toArray() ?? [];
                            $oppReq = $op->requirements_skills ?: [];
                            
                            if (count($oppReq) > 0) {
                                $matched = array_intersect(array_map('strtolower', $myApprovedSkills), array_map('strtolower', $oppReq));
                                $matchPercent = round((count($matched) / count($oppReq)) * 100);
                            } else {
                                $matchPercent = 100;
                            }
                        @endphp
                        <div class="p-6 bg-white dark:bg-[#2b2d31] rounded-[2rem] border flex flex-col justify-between transition-all duration-300 hover-lift shadow-sm
 {{ $matchPercent >= 70 ? 'border-emerald-500/20 bg-emerald-500/[0.015]' : '' }}
 30 && < 'border-amber-500/20 bg-amber-500/[0.015]' 'border-slate-100 bg-white' }} relative overflow-hidden">
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-start gap-4">
                                    <h4 class="font-extrabold text-sm text-[#1e255e] dark:text-white leading-snug">{{ $op->title }}</h4>
                                    <span class="text-[9px] font-bold px-2.5 py-1 rounded-lg border shrink-0
 {{ $matchPercent >= 70 ? 'bg-emerald-500/10 text-emerald-700 border-emerald-500/15' : '' }}
 30 && < 'bg-amber-500/10 text-amber-700 border-amber-500/15' 'bg-slate-100 text-slate-500 dark:text-slate-300 border-slate-200' }}">
                                        ⚡ {{ $matchPercent }}% Match
                                    </span>
                                </div>
                                
                                <!-- PROGRESS BAR PERSENTASE MATCH -->
                                <div class="w-full bg-slate-100 dark:bg-[#232428] rounded-full h-1">
                                    <div class="h-1 rounded-full transition-all duration-500 
 {{ $matchPercent >= 70 ? 'bg-emerald-500' : '' }}
 30 && < 'bg-amber-500' 'bg-indigo-500' }}" 
                                        style="width: {{ $matchPercent }}%"></div>
                                </div>

                                <p class="text-xs text-slate-500 dark:text-slate-300 whitespace-pre-line leading-relaxed">{{ $op->description }}</p>
                                
                                <div>
                                    <div class="text-[9px] text-slate-400 dark:text-slate-400 font-bold uppercase tracking-wider mb-2">Keahlian yang dicari:</div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse($oppReq as $reqSkill)
                                            @php
                                                $hasSkill = in_array(strtolower($reqSkill), array_map('strtolower', $myApprovedSkills));
                                            @endphp
                                            <span class="text-[10px] px-2.5 py-0.5 rounded-full font-bold border transition-colors
 {{ $hasSkill 
 ? 'bg-emerald-500/10 text-emerald-700 border-emerald-500/15' : 'bg-slate-50 dark:bg-white/5 text-slate-500 dark:text-slate-300 border-slate-100 dark:border-white/10' }}">
                                                {{ $reqSkill }}
                                            </span>
                                        @empty
                                            <span class="text-xs text-slate-400 dark:text-slate-400 italic">Tidak memerlukan skill khusus</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 border-t border-slate-50 dark:border-white/5 pt-4 flex items-center justify-between">
                                <span class="text-[9px] text-slate-400 dark:text-slate-400 font-semibold">Dipublikasi {{ $op->created_at->diffForHumans() }}</span>
                                <a href="mailto:admin@talent.com?subject=Minat Proyek: {{ urlencode($op->title) }}" 
                                   class="px-4 py-2 text-xs font-bold text-white bg-indigo-650 hover:bg-indigo-700 rounded-lg shadow-sm">
                                    Daftar Proyek
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center text-slate-400 dark:text-slate-400 italic py-12">Belum ada lowongan proyek.</div>
                    @endforelse
                </div>
                <div class="mt-6">{{ $opportunities->links() }}</div>
            </div>
    @endif
    @endif

    <!-- PRINT-ONLY CV TEMPLATE (Hidden by default, shown during window.print()) -->
    @if(auth()->user() && auth()->user()->isStudent() && auth()->user()->profile)
        <div id="print-cv" class="hidden-on-screen p-10 bg-white dark:bg-[#2b2d31] text-slate-800 dark:text-slate-50 space-y-6">
            <!-- Header -->
            <div class="text-center border-b pb-6 space-y-2">
                <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white uppercase tracking-wide">{{ auth()->user()->name }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-300">NIM: {{ auth()->user()->profile?->nim ?: '-' }} | Program Studi: {{ auth()->user()->profile?->department ?: '-' }}</p>
                <p class="text-xs text-slate-400 dark:text-slate-400">University Talent Hub Verified Professional Profile</p>
            </div>

            <!-- Bio Section -->
            <div class="space-y-2">
                <h3 class="text-sm font-bold uppercase tracking-wider text-indigo-600 border-b pb-1">Tentang Saya</h3>
                <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-200">{{ auth()->user()->profile?->bio ?: 'Mahasiswa aktif dengan minat pengembangan kompetensi profesional.' }}</p>
            </div>

            <!-- Skills Section -->
            <div class="space-y-2">
                <h3 class="text-sm font-bold uppercase tracking-wider text-indigo-600 border-b pb-1">Keahlian & Kompetensi (Terverifikasi Kampus)</h3>
                <div class="flex flex-wrap gap-2 pt-1">
                    @forelse(auth()->user()->profile?->skills()->wherePivot('status', 'approved')->get() as $s)
                        <span class="border border-slate-350 text-slate-800 dark:text-slate-50 text-[10px] font-bold px-3 py-1 rounded-full bg-slate-50 dark:bg-[#1e1f22]">
                            {{ $s->name }}
                        </span>
                    @empty
                        <span class="text-xs text-slate-400 dark:text-slate-400 italic">Belum ada keahlian terverifikasi.</span>
                    @endforelse
                </div>
                <div class="mt-6">{{ $opportunities->links() }}</div>
            </div>

            <!-- Achievements & Submissions Section -->
            <div class="space-y-3">
                <h3 class="text-sm font-bold uppercase tracking-wider text-indigo-650 border-b pb-1">Riwayat Portofolio & Sertifikasi</h3>
                <div class="space-y-3 pt-1">
                    @forelse(auth()->user()->profile?->submissions()->where('status', 'approved')->get() as $sub)
                        <div class="text-xs">
                            <div class="flex justify-between font-bold text-slate-800 dark:text-slate-50">
                                <span>{{ $sub->title }}</span>
                                <span class="text-slate-500 dark:text-slate-300">{{ App\Models\Submission::getReadableType($sub->type) }}</span>
                            </div>
                            <p class="text-slate-500 dark:text-slate-300 mt-0.5 leading-relaxed">{{ $sub->description }}</p>
                        </div>
                    @empty
                        <span class="text-xs text-slate-400 dark:text-slate-400 italic">Belum ada riwayat prestasi atau portofolio terverifikasi.</span>
                    @endforelse
                </div>
                <div class="mt-6">{{ $opportunities->links() }}</div>
            </div>

            <!-- Gamification & Leveling Verification -->
            <div class="space-y-2 pt-6 border-t">
                <div class="flex justify-between items-center text-[10px] text-slate-400 dark:text-slate-400">
                    <span>Poin Kompetensi Terakumulasi: <strong class="text-slate-800 dark:text-slate-50 font-extrabold">{{ auth()->user()->profile?->accumulated_points ?? 0 }} Poin</strong></span>
                    <span>Tingkat Kualifikasi Lencana: <strong class="text-slate-800 dark:text-slate-50 font-extrabold">{{ auth()->user()->profile?->rank['name'] }}</strong></span>
                </div>
            </div>
        </div>
    @endif

    <!-- Floating Quick Demo Panel (Only for Hackathon Presentation) -->
    <div class="fixed bottom-6 right-6 z-[80] flex flex-col items-end gap-2.5">
        <div x-data="{ open: false }" class="flex flex-col items-end gap-2.5">
            <!-- Expandable Menu -->
            <div x-show="open" x-transition class="bg-[#1e1f22] border border-black/20 rounded-3xl p-4 shadow-2xl flex flex-col gap-2 w-52 text-white text-xs">
                <div class="font-bold text-center border-b border-white/10 pb-2 mb-1 text-indigo-300 uppercase tracking-widest text-[9px]">
                    ⚡ Demo Helper Tool
                </div>
                
                <button wire:click="quickLogin('admin')" class="w-full py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl font-semibold transition-colors flex items-center justify-between px-3" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                    <span>🛡️ Login Admin</span>
                    <span>➔</span>
                </button>

                <button wire:click="quickLogin('student')" class="w-full py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl font-semibold transition-colors flex items-center justify-between px-3" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                    <span>👤 Login Budi (Mhs)</span>
                    <span>➔</span>
                </button>
                
                @if(auth()->user() && auth()->user()->isStudent())
                    <button wire:click="quickAddPoints" class="w-full py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-extrabold transition-all flex items-center justify-between px-3 shadow-md shadow-emerald-500/25" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed">
                        <span>Instan +10 Poin</span>
                        <span>＋</span>
                    </button>
                @endif
            </div>

            <!-- Trigger Floating Action Button -->
            <button @click="open = !open" class="h-12 w-12 rounded-full bg-[#5e66e6] hover:bg-indigo-700 text-white shadow-xl flex items-center justify-center font-extrabold text-base transition-all transform hover:scale-105">
                <span x-show="!open">⚡</span>
                <span x-show="open">✕</span>
            </button>
        </div>
    </div>


    <!-- PUBLIC PROFILE MODAL -->
    @if($showPublicProfileModal && $publicProfileData)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-[#313338]/70 backdrop-blur-sm" wire:click="closePublicProfile"></div>
            
            <!-- Modal Content -->
            <div class="relative w-full max-w-2xl bg-white dark:bg-[#2b2d31] rounded-[2.5rem] shadow-2xl overflow-hidden animate-fade-in-up">
                <!-- Cover Banner -->
                <div class="h-32 bg-gradient-to-r from-[#1e255e] to-indigo-600 relative">
                    <button wire:click="closePublicProfile" class="absolute top-4 right-4 text-white/70 hover:text-white bg-black/20 hover:bg-black/40 rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                        ✕
                    </button>
                </div>
                
                <div class="px-8 pb-8">
                    <!-- Avatar & Basic Info -->
                    <div class="flex flex-col sm:flex-row gap-6 relative -top-12">
                        <div class="w-24 h-24 rounded-2xl bg-white dark:bg-[#2b2d31] shadow-lg border-4 border-white flex items-center justify-center font-black text-3xl text-indigo-500 overflow-hidden shrink-0">
                            {{ strtoupper(substr($publicProfileData->user->name, 0, 2)) }}
                        </div>
                        <div class="pt-14 sm:pt-14 flex-1">
                            <h2 class="text-2xl font-black text-[#1e255e] dark:text-white">{{ $publicProfileData->user->name }}</h2>
                            <div class="text-xs font-bold text-slate-400 dark:text-slate-400 mt-1 uppercase tracking-wider">
                                {{ $publicProfileData->department ?: 'Program Studi Belum Diisi' }} • NIM: {{ $publicProfileData->nim ?: '-' }}
                            </div>
                        </div>
                        <div class="pt-2 sm:pt-14 text-left sm:text-right">
                            <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Total Poin</div>
                            <div class="text-2xl font-black text-emerald-600">{{ $publicProfileData->points }} ⚡</div>
                        </div>
                    </div>
                    
                    <!-- Bio & Rank -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-2">
                        <div class="md:col-span-2 space-y-4">
                            <div>
                                <h3 class="text-sm font-bold text-[#1e255e] dark:text-white mb-2">Tentang Saya</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-200 leading-relaxed">{{ $publicProfileData->bio ?: 'Mahasiswa ini belum menuliskan bio.' }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-bold text-[#1e255e] dark:text-white mb-2 border-b border-slate-100 dark:border-white/10 pb-2">Keahlian Terverifikasi</h3>
                                <div class="flex flex-wrap gap-2 mt-3">
                                    @forelse($publicProfileData->skills as $skill)
                                        <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-100 shadow-sm flex items-center gap-1.5">
                                            <span>✓</span> {{ $skill->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400 dark:text-slate-400 italic">Belum ada skill yang diverifikasi kampus.</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="p-4 bg-slate-50 dark:bg-[#1e1f22] rounded-2xl border border-slate-100 dark:border-white/10">
                                <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider mb-2">Peringkat Saat Ini</div>
                                @php $rank = $publicProfileData->rank; @endphp
                                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-black border bg-white dark:bg-[#2b2d31] {{ $rank['class'] }} shadow-sm w-full justify-center">
                                    <span class="text-xl">{{ $rank['emoji'] }}</span>
                                    <span>{{ $rank['name'] }}</span>
                                </div>
                            </div>
                            
                            <div class="p-4 bg-slate-50 dark:bg-[#1e1f22] rounded-2xl border border-slate-100 dark:border-white/10">
                                <div class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider mb-2">Lencana Prestasi</div>
                                <div class="flex flex-wrap gap-2">
                                                                        @forelse($publicProfileData->badges as $badge)
                                        <div class="px-3 py-1.5 bg-indigo-50 rounded-xl border border-indigo-100 text-indigo-800 text-xs font-bold flex items-center gap-1.5 shadow-sm cursor-help" title="{{ $badge->description }}">
                                            <span class="text-sm">{{ $badge->icon }}</span>
                                            <span>{{ $badge->name }}</span>
                                        </div>
                                    @empty
                                        <span class="text-xs text-slate-400 dark:text-slate-400 italic">Belum ada lencana yang diraih.</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    @script
    <script>
        const renderChart = () => {
            setTimeout(() => {
                const canvas = document.getElementById('skillBarChart');
                if (!canvas) return;
                
                if (window.mySkillChart) {
                    window.mySkillChart.destroy();
                }
                
                window.mySkillChart = new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode(array_column($skillDistribution, 'name')) !!},
                        datasets: [{
                            label: 'Total Mahasiswa',
                            data: {!! json_encode(array_column($skillDistribution, 'count')) !!},
                            backgroundColor: '#4f46e5',
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }, 50);
        };
        
        renderChart();
        $wire.on('refreshComponent', () => renderChart());
    </script>
    @endscript
</div>
