<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->user->name }} - Profil Talenta Universitas</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />
    
    <!-- Tailwind CSS (via CDN for standalone view) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .glass-panel { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5); }
    </style>
</head>
<body class="antialiased text-slate-800 selection:bg-indigo-500 selection:text-white">

    <!-- Navbar -->
    <nav class="w-full bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2 font-black text-[#1e255e] text-lg tracking-tight">
                <span class="text-2xl">🎓</span>
                University Talent Hub
            </div>
            <a href="{{ route('login') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">
                Masuk / Daftar
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-12">
        
        <!-- Header Banner -->
        <div class="relative w-full rounded-t-[3rem] h-48 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500"></div>

        <!-- Profile Card -->
        <div class="bg-white rounded-b-[3rem] shadow-xl shadow-indigo-100/50 p-10 -mt-10 relative z-10 mx-4 border border-slate-100">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                
                <!-- Avatar -->
                <div class="w-32 h-32 rounded-[2rem] bg-indigo-50 border-4 border-white shadow-lg flex items-center justify-center text-5xl flex-shrink-0 -mt-20 z-20 overflow-hidden relative group">
                    @if($profile->avatar)
                        <img src="{{ Storage::url($profile->avatar) }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($profile->user->name, 0, 1)) }}
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-3xl font-black text-[#1e255e]">{{ $profile->user->name }}</h1>
                        <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold border border-emerald-200">
                            ✓ Mahasiswa Terverifikasi
                        </span>
                    </div>
                    
                    <div class="text-slate-500 font-medium mt-1.5 flex items-center gap-4 text-sm">
                        <span>NIM: {{ $profile->nim }}</span>
                        <span>•</span>
                        <span>Program Studi: {{ $profile->department }}</span>
                    </div>

                    <p class="mt-4 text-slate-600 leading-relaxed text-sm max-w-3xl">
                        {{ $profile->bio ?? 'Mahasiswa ini belum menuliskan deskripsi profilnya.' }}
                    </p>
                </div>

                <!-- Rank Box -->
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100 min-w-[200px] text-center">
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Level Talent</div>
                    <div class="text-4xl mb-1">{{ $profile->rank['emoji'] }}</div>
                    <div class="font-black text-indigo-900">{{ $profile->rank['name'] }}</div>
                    <div class="text-xs font-bold text-indigo-600 mt-1" title="Berdasarkan 365 hari terakhir">{{ $profile->active_points }} Poin Aktif</div>
                    <div class="text-[9px] text-slate-400 mt-1">Total Seumur Hidup: {{ $profile->accumulated_points }}</div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8 mx-4">
            
            <!-- Left: Skills -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Verified Skills -->
                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="text-sm font-black text-[#1e255e] uppercase tracking-wider mb-5 flex items-center gap-2">
                        <span>🎯</span> Keahlian Terverifikasi
                    </h3>
                    
                    @if($approvedSkills->isEmpty())
                        <div class="text-xs text-slate-400 italic">Belum ada keahlian terverifikasi.</div>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach($approvedSkills as $skill)
                                <div class="bg-indigo-50 text-indigo-700 px-4 py-2 rounded-xl text-xs font-bold border border-indigo-100 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                    {{ $skill->name }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Stats / Contact CTA -->
                <div class="bg-[#1e1f22] text-white rounded-[2rem] p-8 shadow-xl text-center">
                    <div class="text-4xl mb-4">💼</div>
                    <h3 class="font-bold mb-2">Tertarik Merekrut?</h3>
                    <p class="text-xs text-slate-300 mb-6 leading-relaxed">
                        Mahasiswa ini terdaftar secara resmi di University Talent Hub. Segala pencapaian telah diverifikasi.
                    </p>
                    <a href="mailto:{{ $profile->user->email }}" class="inline-block bg-white text-[#1e255e] font-black px-6 py-3 rounded-xl text-xs hover:bg-slate-100 transition-colors w-full">
                        Hubungi via Email
                    </a>
                </div>
            </div>

            <!-- Right: Portfolios -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="text-sm font-black text-[#1e255e] uppercase tracking-wider mb-6 flex items-center gap-2">
                        <span>🏆</span> Portofolio & Pencapaian Resmi
                    </h3>

                    @if($approvedSubmissions->isEmpty())
                        <div class="text-center py-12">
                            <div class="text-4xl mb-3 opacity-50">📂</div>
                            <div class="text-sm font-bold text-slate-500">Belum ada portofolio publik.</div>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($approvedSubmissions as $sub)
                                <div class="group relative bg-slate-50 border border-slate-100 p-6 rounded-[1.5rem] hover:shadow-md hover:border-indigo-100 transition-all">
                                    
                                    <div class="absolute top-6 right-6 flex items-center gap-2 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Verified
                                    </div>

                                    <div class="text-xs font-bold text-indigo-600 mb-2">{{ App\Models\Submission::getReadableType($sub->type) }}</div>
                                    <h4 class="text-lg font-extrabold text-[#1e255e] pr-20">{{ $sub->title }}</h4>
                                    
                                    <p class="text-sm text-slate-600 mt-2 mb-4 leading-relaxed">{{ $sub->description }}</p>
                                    
                                    @if($sub->file_path)
                                        <div class="flex items-center gap-4">
                                            <a href="{{ Storage::url($sub->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1e255e] bg-white border border-slate-200 px-4 py-2 rounded-lg hover:bg-slate-50 transition-colors">
                                                <span>📄</span> Lihat Dokumen Bukti
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-20 py-8 border-t border-slate-200 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} University Talent Hub. Dipersembahkan oleh Sistem Informasi Kampus.
    </footer>

</body>
</html>
