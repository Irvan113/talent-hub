<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<!-- Sidebar -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-[150%]'" class="fixed md:static top-4 left-0 z-50 w-72 bg-[#1e255e] dark:bg-[#1e1f22] text-white m-4 md:mr-0 h-[calc(100vh-2rem)] rounded-[2.5rem] flex flex-col justify-between p-7 shadow-2xl shrink-0 transition-transform duration-300 md:translate-x-0">
    <div class="space-y-8 relative">
        <!-- Mobile Close Button -->
        <button @click="sidebarOpen = false" class="md:hidden absolute -right-2 -top-2 w-8 h-8 flex items-center justify-center bg-white/10 hover:bg-white/20 rounded-full text-white/70 transition-colors">
            ✕
        </button>
        <!-- Logo Brand -->
        <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 font-extrabold text-xl tracking-tight text-white border-b border-white/10 pb-5 hover:opacity-80 transition-opacity">
            <span class="p-2 bg-white/10 text-white rounded-2xl text-lg">🎓</span>
            <span>Talent Hub</span>
        </a>

        <!-- User Profile Avatar Card (Matching Databerry) -->
        <a href="{{ auth()->user()->isAdmin() ? '#' : route('dashboard', ['page' => 'profile']) }}" {{ auth()->user()->isAdmin() ? '' : 'wire:navigate' }} class="flex items-center justify-between p-3.5 bg-white/5 rounded-2xl border border-white/5 transition-colors {{ auth()->user()->isAdmin() ? 'cursor-default' : 'hover:bg-white/10 cursor-pointer' }}">
            <div class="flex items-center gap-3">
                <!-- Avatar placeholder or User Name First Letter -->
                <div class="h-10 w-10 rounded-xl bg-indigo-500/35 border border-indigo-400/50 flex items-center justify-center font-bold text-white text-base">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div>
                    <div class="font-extrabold text-sm text-white tracking-wide truncate max-w-[120px]">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-indigo-300 font-semibold uppercase tracking-wider mt-0.5">
                        {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Mahasiswa' }}
                    </div>
                </div>
            </div>
            @if(!auth()->user()->isAdmin())
            <div class="h-6 w-6 rounded-lg bg-white/10 flex items-center justify-center text-xs text-white">
                ⚙️
            </div>
            @endif
        </a>

        <!-- Menu Navigation Links -->
        <nav class="space-y-2" @click="sidebarOpen = false">
            <!-- We will emit event or redirect page query -->
            @php
                // Get page parameter from referrer or URL if possible
                $currentPage = request()->query('page', 'home');
            @endphp

            <a href="{{ route('dashboard', ['page' => 'home']) }}" wire:navigate
                class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5
                {{ $currentPage === 'home' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <span class="text-base">📊</span>
                    <span>Dashboard</span>
                </div>
                <span class="text-[10px] opacity-60">❯</span>
            </a>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('dashboard', ['page' => 'verify']) }}" wire:navigate
                    class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5 relative
                    {{ $currentPage === 'verify' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-base">🛡️</span>
                        <span>Verifikasi</span>
                    </div>
                    @if(App\Models\Submission::where('status', 'pending')->count() > 0)
                        <span class="absolute right-7 top-4 flex h-2 w-2 rounded-full bg-rose-500 ring-2 ring-indigo-900 animate-pulse"></span>
                    @endif
                    <span class="text-[10px] opacity-60">❯</span>
                </a>

                <a href="{{ route('dashboard', ['page' => 'rewards']) }}" wire:navigate
                    class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5
                    {{ $currentPage === 'rewards' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-base">🎁</span>
                        <span>Kelola Reward</span>
                    </div>
                    <span class="text-[10px] opacity-60">❯</span>
                </a>

                <a href="{{ route('dashboard', ['page' => 'opportunities']) }}" wire:navigate
                    class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5
                    {{ $currentPage === 'opportunities' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-base">💼</span>
                        <span>Kelola Lowongan</span>
                    </div>
                    <span class="text-[10px] opacity-60">❯</span>
                </a>
            @else
                <a href="{{ route('dashboard', ['page' => 'profile']) }}" wire:navigate
                    class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5
                    {{ $currentPage === 'profile' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-base">👤</span>
                        <span>Profil Saya</span>
                    </div>
                    <span class="text-[10px] opacity-60">❯</span>
                </a>

                <a href="{{ route('dashboard', ['page' => 'verify']) }}" wire:navigate
                    class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5
                    {{ $currentPage === 'verify' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-base">📤</span>
                        <span>Ajukan Bukti</span>
                    </div>
                    <span class="text-[10px] opacity-60">❯</span>
                </a>

                <a href="{{ route('dashboard', ['page' => 'leaderboard']) }}" wire:navigate
                    class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5
                    {{ $currentPage === 'leaderboard' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-base">🏆</span>
                        <span>Leaderboard</span>
                    </div>
                    <span class="text-[10px] opacity-60">❯</span>
                </a>

                <a href="{{ route('dashboard', ['page' => 'rewards']) }}" wire:navigate
                    class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5
                    {{ $currentPage === 'rewards' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-base">🎁</span>
                        <span>Katalog Reward</span>
                    </div>
                    <span class="text-[10px] opacity-60">❯</span>
                </a>

                <a href="{{ route('dashboard', ['page' => 'opportunities']) }}" wire:navigate
                    class="flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-white/5
                    {{ $currentPage === 'opportunities' ? 'bg-[#5e66e6] text-white shadow-lg shadow-indigo-650/15' : 'text-indigo-250/70 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-base">💼</span>
                        <span>Lowongan Loker</span>
                    </div>
                    <span class="text-[10px] opacity-60">❯</span>
                </a>
            @endif
        </nav>
    </div>

    <!-- Bottom Actions: Toggle & Logout -->
    <div class="border-t border-white/10 pt-5 flex flex-col gap-2">
        <button onclick="window.toggleTheme()" x-data="{ isDark: document.documentElement.classList.contains('dark') }" @theme-changed.window="isDark = $event.detail === 'dark'" class="w-full flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold text-white/80 hover:text-white hover:bg-white/5 transition-all duration-300">
            <div class="flex items-center gap-3">
                <span class="text-base" x-show="!isDark">🌙</span>
                <span class="text-base" x-show="isDark" style="display:none">☀️</span>
                <span x-show="!isDark">Mode Gelap</span>
                <span x-show="isDark" style="display:none">Mode Terang</span>
            </div>
        </button>
        <button wire:click="logout" class="w-full flex items-center justify-between p-3.5 rounded-2xl text-sm font-bold text-rose-300/80 hover:text-rose-200 hover:bg-rose-500/10 transition-all duration-300">
            <div class="flex items-center gap-3">
                <span class="text-base">🚪</span>
                <span>Log Out</span>
            </div>
            <span class="text-[10px] opacity-60">❯</span>
        </button>
    </div>
</aside>
