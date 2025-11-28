<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="w-full">
    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-xl font-semibold text-white">Create an account</h2>
        <p class="mt-2 text-sm text-neutral-500">Get started with your free account</p>
    </div>

    <!-- Form -->
    <form wire:submit="register" class="space-y-5">
        <!-- Name -->
        <div class="space-y-2">
            <label for="name" class="block text-sm font-medium text-neutral-300">Full Name</label>
            <div class="mt-1">
                <input 
                    wire:model="name" 
                    id="name" 
                    type="text" 
                    required 
                    autofocus 
                    autocomplete="name"
                    class="block w-full rounded-xl border-neutral-800 bg-neutral-900 text-neutral-200 placeholder-neutral-600 focus:border-neutral-600 focus:ring-0 transition-colors sm:text-sm px-4 py-2.5"
                    placeholder="John Doe"
                >
            </div>
            @error('name')
                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="space-y-2">
            <label for="email" class="block text-sm font-medium text-neutral-300">Email address</label>
            <div class="mt-1">
                <input 
                    wire:model="email" 
                    id="email" 
                    type="email" 
                    required 
                    autocomplete="username"
                    class="block w-full rounded-xl border-neutral-800 bg-neutral-900 text-neutral-200 placeholder-neutral-600 focus:border-neutral-600 focus:ring-0 transition-colors sm:text-sm px-4 py-2.5"
                    placeholder="you@example.com"
                >
            </div>
            @error('email')
                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="block text-sm font-medium text-neutral-300">Password</label>
            <div class="mt-1">
                <input 
                    wire:model="password" 
                    id="password" 
                    type="password" 
                    required 
                    autocomplete="new-password"
                    class="block w-full rounded-xl border-neutral-800 bg-neutral-900 text-neutral-200 placeholder-neutral-600 focus:border-neutral-600 focus:ring-0 transition-colors sm:text-sm px-4 py-2.5"
                    placeholder="••••••••"
                >
            </div>
            @error('password')
                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <label for="password_confirmation" class="block text-sm font-medium text-neutral-300">Confirm Password</label>
            <div class="mt-1">
                <input 
                    wire:model="password_confirmation" 
                    id="password_confirmation" 
                    type="password" 
                    required 
                    autocomplete="new-password"
                    class="block w-full rounded-xl border-neutral-800 bg-neutral-900 text-neutral-200 placeholder-neutral-600 focus:border-neutral-600 focus:ring-0 transition-colors sm:text-sm px-4 py-2.5"
                    placeholder="••••••••"
                >
            </div>
            @error('password_confirmation')
                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit -->
        <div>
            <button 
                type="submit" 
                class="flex w-full justify-center items-center gap-2 rounded-xl bg-white py-2.5 px-4 text-sm font-semibold text-black shadow-sm hover:bg-neutral-200 focus:outline-none focus:ring-2 focus:ring-neutral-500 focus:ring-offset-2 transition-all disabled:opacity-70 disabled:cursor-not-allowed"
                wire:loading.attr="disabled"
            >
                <span>Create account</span>
                <svg wire:loading class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>
    </form>

    <!-- Login Link -->
    <p class="mt-6 text-center text-sm text-neutral-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-white hover:underline" wire:navigate>
            Sign in
        </a>
    </p>
</div>
