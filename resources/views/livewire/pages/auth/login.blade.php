<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    public function loginAsAdmin(): void
    {
        $this->form->email = 'admin@talent.com';
        $this->form->password = 'password';
        $this->login();
    }

    public function loginAsStudent(): void
    {
        $this->form->email = 'budi@talent.com';
        $this->form->password = 'password';
        $this->login();
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Demo Fast Login (Netflix Style) -->
    <div class="mb-8">
        <div class="flex items-center gap-4 mb-5">
            <div class="h-px bg-slate-200 dark:bg-white/10 flex-1"></div>
            <div class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">1-Click Login (Demo)</div>
            <div class="h-px bg-slate-200 dark:bg-white/10 flex-1"></div>
        </div>
        
        <div class="flex justify-center gap-8">
            <!-- Admin Avatar -->
            <button wire:click="loginAsAdmin" type="button" class="group flex flex-col items-center gap-3 focus:outline-none">
                <div class="w-16 h-16 rounded-[1.25rem] bg-slate-100 dark:bg-[#1e1f22] border-2 border-slate-200 dark:border-white/5 group-hover:border-indigo-500 dark:group-hover:border-indigo-400 group-hover:scale-105 group-hover:shadow-lg transition-all duration-300 flex items-center justify-center text-2xl relative overflow-hidden">
                    <div class="absolute inset-0 bg-indigo-500/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    🛡️
                </div>
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">Administrator</span>
            </button>

            <!-- Student Avatar -->
            <button wire:click="loginAsStudent" type="button" class="group flex flex-col items-center gap-3 focus:outline-none">
                <div class="w-16 h-16 rounded-[1.25rem] bg-slate-100 dark:bg-[#1e1f22] border-2 border-slate-200 dark:border-white/5 group-hover:border-indigo-500 dark:group-hover:border-indigo-400 group-hover:scale-105 group-hover:shadow-lg transition-all duration-300 flex items-center justify-center text-2xl relative overflow-hidden">
                    <div class="absolute inset-0 bg-indigo-500/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    👨‍🎓
                </div>
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">Mahasiswa</span>
            </button>
        </div>
        
        <div class="flex items-center gap-4 mt-5 mb-2">
            <div class="h-px bg-slate-200 dark:bg-white/10 flex-1"></div>
            <div class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Atau Login Manual</div>
            <div class="h-px bg-slate-200 dark:bg-white/10 flex-1"></div>
        </div>
    </div>

    <form wire:submit="login" class="space-y-5">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" id="email" class="block w-full py-2.5" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="form.password" id="password" class="block w-full py-2.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</div>
