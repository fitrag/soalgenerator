<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="space-y-2">
            <h1 class="text-3xl font-bold tracking-tight text-white">{{ __('Users') }}</h1>
            <p class="text-zinc-400">{{ __('Manage system users and their roles.') }}</p>
        </div>
        <button 
            wire:click="create"
            class="inline-flex items-center px-4 py-2 bg-white text-black text-sm font-semibold rounded-xl hover:bg-zinc-200 transition-colors"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            {{ __('Add User') }}
        </button>
    </div>

    @if (session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm">
            {{ session('message') }}
        </div>
    @endif

    <!-- Users Table -->
    <div class="bg-zinc-900/30 border border-zinc-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-800 bg-zinc-900/50">
                        <th class="px-6 py-4 font-medium text-zinc-300">{{ __('Name') }}</th>
                        <th class="px-6 py-4 font-medium text-zinc-300">{{ __('Email') }}</th>
                        <th class="px-6 py-4 font-medium text-zinc-300">{{ __('Role') }}</th>
                        <th class="px-6 py-4 font-medium text-zinc-300">{{ __('Joined') }}</th>
                        <th class="px-6 py-4 font-medium text-zinc-300 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @forelse($users as $user)
                        <tr class="group hover:bg-zinc-900/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-zinc-800 flex items-center justify-center text-xs font-bold text-zinc-400">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-white">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-zinc-400">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-500/10 text-purple-400 border border-purple-500/20' : 'bg-zinc-800 text-zinc-400 border border-zinc-700' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-zinc-500">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button 
                                        wire:click="edit({{ $user->id }})"
                                        class="text-zinc-500 hover:text-white transition-colors"
                                        title="{{ __('Edit User') }}"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <button 
                                            wire:click="delete({{ $user->id }})"
                                            wire:confirm="{{ __('Are you sure you want to delete this user?') }}"
                                            class="flex items-center gap-2 text-zinc-500 hover:text-red-400 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                            title="{{ __('Delete User') }}"
                                            wire:loading.attr="disabled"
                                            wire:target="delete({{ $user->id }})"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            <svg wire:loading wire:target="delete({{ $user->id }})" class="animate-spin h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500">
                                {{ __('No users found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-zinc-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal -->
    @if($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center px-4 py-6 sm:px-0" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="closeModal"></div>

            <!-- Modal Panel -->
            <div class="relative bg-[#0a0a0a] border border-zinc-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-lg">
                <form wire:submit.prevent="store">
                    <div class="px-6 py-6 space-y-6">
                        <h3 class="text-lg font-semibold text-white" id="modal-title">
                            {{ $userId ? __('Edit User') : __('Create User') }}
                        </h3>

                        <div class="space-y-4">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-zinc-300">{{ __('Name') }}</label>
                                <input wire:model="name" type="text" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-2.5 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors">
                                @error('name') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-medium text-zinc-300">{{ __('Email') }}</label>
                                <input wire:model="email" type="email" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-2.5 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors">
                                @error('email') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-medium text-zinc-300">{{ __('Role') }}</label>
                                <select wire:model="role" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-2.5 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors appearance-none">
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                                @error('role') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-medium text-zinc-300">{{ __('Password') }}</label>
                                <input wire:model="password" type="password" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-2.5 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors" placeholder="{{ $userId ? 'Leave blank to keep current' : '' }}">
                                @error('password') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-zinc-900/30 border-t border-zinc-800 flex justify-end gap-3">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 text-sm font-medium text-zinc-400 hover:text-white transition-colors">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-white text-black text-sm font-semibold rounded-xl hover:bg-zinc-200 transition-colors disabled:opacity-70" wire:loading.attr="disabled">
                            <span>{{ __('Save') }}</span>
                            <svg wire:loading class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
