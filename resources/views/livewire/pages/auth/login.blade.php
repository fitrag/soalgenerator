<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="w-full">
    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-xl font-semibold text-white">Welcome back</h2>
        <p class="mt-2 text-sm text-neutral-500">Please sign in to your account</p>
    </div>

    <!-- Form -->
    <form wire:submit="login" class="space-y-5">
        <!-- Email -->
        <div class="space-y-2">
            <label for="email" class="block text-sm font-medium text-neutral-300">Email address</label>
            <div class="mt-1">
                <input 
                    wire:model="form.email" 
                    id="email" 
                    type="email" 
                    required 
                    autofocus 
                    autocomplete="username"
                    class="block w-full rounded-xl border-neutral-800 bg-neutral-900 text-neutral-200 placeholder-neutral-600 focus:border-neutral-600 focus:ring-0 transition-colors sm:text-sm px-4 py-2.5"
                    placeholder="you@example.com"
                >
            </div>
            @error('form.email')
                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="block text-sm font-medium text-neutral-300">Password</label>
            <div class="mt-1">
                <input 
                    wire:model="form.password" 
                    id="password" 
                    type="password" 
                    required 
                    autocomplete="current-password"
                    class="block w-full rounded-xl border-neutral-800 bg-neutral-900 text-neutral-200 placeholder-neutral-600 focus:border-neutral-600 focus:ring-0 transition-colors sm:text-sm px-4 py-2.5"
                    placeholder="••••••••"
                >
            </div>
            @error('form.password')
                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember & Forgot -->
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input wire:model="form.remember" id="remember-me" type="checkbox" class="h-4 w-4 rounded border-neutral-700 bg-neutral-900 text-white focus:ring-0 focus:ring-offset-0">
                <label for="remember-me" class="ml-2 block text-sm text-neutral-400">Remember me</label>
            </div>

            @if (Route::has('password.request'))
                <div class="text-sm">
                    <a href="{{ route('password.request') }}" class="font-medium text-neutral-400 hover:text-white transition-colors" wire:navigate>
                        Forgot password?
                    </a>
                </div>
            @endif
        </div>

        <!-- Submit -->
        <div>
            <button 
                type="submit" 
                class="flex w-full justify-center items-center gap-2 rounded-xl bg-white py-2.5 px-4 text-sm font-semibold text-black shadow-sm hover:bg-neutral-200 focus:outline-none focus:ring-2 focus:ring-neutral-500 focus:ring-offset-2 transition-all disabled:opacity-70 disabled:cursor-not-allowed"
                wire:loading.attr="disabled"
            >
                <span>Sign in</span>
                <svg wire:loading class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>
    </form>

    <!-- Register Link -->
    <p class="mt-6 text-center text-sm text-neutral-500">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-medium text-white hover:underline" wire:navigate>
            Sign up
        </a>
    </p>
</div>
