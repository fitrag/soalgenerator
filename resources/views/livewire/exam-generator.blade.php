<div class="space-y-12">
    
    <!-- Header -->
    <div class="space-y-2">
        <h1 class="text-3xl font-bold tracking-tight text-white">{{ __('Generate Exam') }}</h1>
        <p class="text-zinc-400">{{ __('Create high-quality exam questions instantly using AI.') }}</p>
    </div>

    <!-- Configuration Form -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        <!-- Left Column: Inputs -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- API Key Warning -->
            @if(!$hasApiKey)
                <div class="p-4 rounded-xl bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <p class="font-semibold">{{ __('API Key Missing') }}</p>
                        <p class="mt-1">{{ __('Please configure the Gemini API Key in the') }} <a href="{{ route('settings') }}" class="underline hover:text-yellow-300">{{ __('Settings') }}</a> {{ __('page to generate exams.') }}</p>
                    </div>
                </div>
            @endif

            <!-- Main Inputs -->
            <div class="space-y-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-zinc-300">{{ __('Topic or Subject') }}</label>
                    <input 
                        wire:model="topic" 
                        type="text" 
                        class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-200 placeholder-zinc-600 focus:border-zinc-600 focus:ring-0 transition-colors" 
                        placeholder="{{ __('Topic Placeholder') }}"
                    >
                    @error('topic') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-zinc-300">{{ __('Question Count') }}</label>
                        <input 
                            wire:model="count" 
                            type="number" 
                            min="1" 
                            max="100" 
                            class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors"
                        >
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-zinc-300">{{ __('Difficulty') }}</label>
                        <select wire:model="difficulty" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors appearance-none">
                            <option value="Easy">{{ __('Easy') }}</option>
                            <option value="Medium">{{ __('Medium') }}</option>
                            <option value="Hard">{{ __('Hard') }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-zinc-300">{{ __('Question Type') }}</label>
                        <select wire:model="type" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors appearance-none">
                            <option value="Multiple Choice">{{ __('Multiple Choice') }}</option>
                            <option value="Essay">{{ __('Essay') }}</option>
                            <option value="True/False">{{ __('True/False') }}</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-zinc-300">{{ __('Language') }}</label>
                        <select wire:model="language" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors appearance-none">
                            <option value="id">Bahasa Indonesia</option>
                            <option value="en">English</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-zinc-300">{{ __('Export Template') }}</label>
                    <select wire:model.live="exportTemplate" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-200 focus:border-zinc-600 focus:ring-0 transition-colors appearance-none">
                        <option value="zycbt">ZyCBT (Default)</option>
                        <option value="format-b">Format Soal B</option>
                    </select>
                </div>



                @if($exportTemplate === 'format-b')
                <div class="space-y-2">
                    <label class="text-sm font-medium text-zinc-300">{{ __('Class (Roman Numerals)') }}</label>
                    <input 
                        wire:model="classRoman" 
                        type="text" 
                        class="w-full bg-zinc-900/50 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-200 placeholder-zinc-600 focus:border-zinc-600 focus:ring-0 transition-colors" 
                        placeholder="e.g. X, XI, XII"
                    >
                </div>
                @endif
            </div>

            <!-- Action Button -->
            <div class="pt-4">
                <button 
                    wire:click="generate" 
                    wire:loading.attr="disabled"
                    class="group flex w-full justify-center items-center gap-2 py-3.5 px-4 border border-transparent text-sm font-semibold rounded-xl text-black bg-white hover:bg-zinc-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-zinc-500 disabled:opacity-70 disabled:cursor-not-allowed transition-all"
                >
                    <span>{{ __('Generate Questions') }}</span>
                    <svg wire:loading.remove class="w-4 h-4 text-zinc-600 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                    <svg wire:loading class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
                <div wire:stream="progress" class="text-center text-sm text-zinc-400 min-h-[20px] mt-2">
                    {{ $generationProgress }}
                </div>
            </div>

            <!-- Error Message -->
            @if($error)
                <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $error }}
                </div>
            @endif
        </div>

        <!-- Right Column: Info / Preview -->
        <div class="hidden lg:block">
            <div class="sticky top-8 p-6 rounded-2xl border border-zinc-800 bg-zinc-900/30 space-y-6">
                <div class="space-y-2">
                    <h3 class="text-lg font-semibold text-white">{{ __('Pro Tips') }}</h3>
                    <p class="text-sm text-zinc-400 leading-relaxed">
                        {{ __('For best results, be specific with your topic. Instead of "History", try "European History 1900-1950".') }}
                    </p>
                </div>
                <div class="space-y-2">
                    <h3 class="text-lg font-semibold text-white">{{ __('Exporting') }}</h3>
                    <p class="text-sm text-zinc-400 leading-relaxed">
                        {{ __('Generated questions can be exported directly to Excel format compatible with your LMS.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    @if($generatedQuestions)
    <div 
        id="results-section"
        class="space-y-8 pt-8 border-t border-zinc-800"
        x-data
        x-init="$el.scrollIntoView({ behavior: 'smooth', block: 'start' })"
    >
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">{{ __('Generated Results') }}</h2>
            <div class="flex items-center gap-3">
                <div x-data="{ show: false }" x-on:exam-saved.window="show = true; setTimeout(() => show = false, 3000)" x-show="show" x-transition class="text-sm text-emerald-400 font-medium">
                    {{ __('Saved to Library!') }}
                </div>
                <button 
                    wire:click="save" 
                    class="inline-flex items-center px-4 py-2 border border-zinc-700 rounded-lg text-sm font-medium text-zinc-300 hover:bg-zinc-800 hover:text-white transition-colors"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    {{ __('Save to Library') }}
                </button>
                <button 
                    wire:click="exportExcel" 
                    class="inline-flex items-center px-4 py-2 border border-zinc-700 rounded-lg text-sm font-medium text-zinc-300 hover:bg-zinc-800 hover:text-white transition-colors"
                >
                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    {{ __('Export to Excel') }}
                </button>
            </div>
        </div>

        <div class="grid gap-6">
            @foreach($generatedQuestions as $index => $q)
                <div class="group p-6 rounded-2xl border border-zinc-800 bg-zinc-900/30 hover:border-zinc-700 transition-colors">
                    <div class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-zinc-800 flex items-center justify-center text-sm font-bold text-zinc-400">
                            {{ $index + 1 }}
                        </span>
                        <div class="flex-1 space-y-4">
                            <div class="flex items-start justify-between gap-4">
                                <h3 class="text-base font-medium text-zinc-200 leading-relaxed">{{ $q['question'] }}</h3>
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-zinc-800 text-zinc-400 border border-zinc-700">
                                    {{ $q['difficulty'] ?? $difficulty }}
                                </span>
                            </div>

                            @if(isset($q['answers']) && is_array($q['answers']))
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                                    @foreach($q['answers'] as $idx => $ans)
                                        <div class="flex items-center p-3 rounded-lg border {{ $ans['correct'] ? 'border-emerald-500/30 bg-emerald-500/5' : 'border-zinc-800 bg-zinc-900/50' }}">
                                            <span class="w-6 h-6 rounded-md flex items-center justify-center text-xs font-bold mr-3 {{ $ans['correct'] ? 'bg-emerald-500 text-black' : 'bg-zinc-800 text-zinc-500' }}">
                                                {{ chr(65 + $idx) }}
                                            </span>
                                            <span class="text-sm {{ $ans['correct'] ? 'text-emerald-400' : 'text-zinc-400' }}">
                                                {{ $ans['text'] }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
