<div class="space-y-8">
    <!-- Header -->
    <div class="space-y-2">
        <h1 class="text-3xl font-bold tracking-tight text-white">{{ __('Library') }}</h1>
        <p class="text-zinc-400">{{ __('Manage your generated exams and questions.') }}</p>
    </div>

    <!-- Exam List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($exams as $exam)
            <div class="group relative bg-zinc-900/30 border border-zinc-800 rounded-2xl p-6 hover:border-zinc-700 transition-all">
                <div class="flex justify-between items-start mb-4">
                    <div class="space-y-1">
                        <h3 class="font-semibold text-white text-lg line-clamp-1">{{ $exam->topic }}</h3>
                        <p class="text-xs text-zinc-500">{{ $exam->created_at->format('M d, Y • H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 rounded-md bg-zinc-800 text-xs font-medium text-zinc-400 border border-zinc-700">
                            {{ $exam->difficulty }}
                        </span>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-zinc-400">{{ __('Questions') }}</span>
                        <span class="text-white font-medium">{{ count($exam->questions) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-zinc-400">{{ __('Type') }}</span>
                        <span class="text-white font-medium">{{ $exam->type }}</span>
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3 pt-4 border-t border-zinc-800/50">
                    <a 
                        href="{{ route('library.detail', $exam->id) }}"
                        class="flex-1 px-4 py-2 text-sm font-medium text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors text-center"
                        wire:navigate
                    >
                        {{ __('View') }}
                    </a>
                    <button 
                        wire:click="delete({{ $exam->id }})"
                        wire:confirm="{{ __('Are you sure you want to delete this exam?') }}"
                        class="flex-1 flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-lg transition-colors text-center disabled:opacity-50 disabled:cursor-not-allowed"
                        wire:loading.attr="disabled"
                        wire:target="delete({{ $exam->id }})"
                    >
                        <span>{{ __('Delete') }}</span>
                        <svg wire:loading wire:target="delete({{ $exam->id }})" class="animate-spin h-4 w-4 text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="w-16 h-16 rounded-full bg-zinc-900 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 0 012 2v6a2 0 01-2 2H5a2 0 01-2-2v-6a2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-white">{{ __('No exams found.') }}</h3>
                <p class="text-zinc-500 mt-1">{{ __('Generate your first exam to see it here.') }}</p>
                <a href="{{ route('dashboard') }}" class="inline-block mt-4 px-4 py-2 bg-white text-black text-sm font-semibold rounded-lg hover:bg-zinc-200 transition-colors">
                    {{ __('Generate Exam') }}
                </a>
            </div>
        @endforelse
    </div>
</div>
