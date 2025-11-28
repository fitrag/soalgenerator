<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-2">
            <div class="flex items-center gap-3">
                <a href="{{ route('library') }}" class="p-2 rounded-lg bg-zinc-800 text-zinc-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-3xl font-bold tracking-tight text-white">{{ $exam->topic }}</h1>
            </div>
            <div class="flex items-center gap-3 text-sm text-zinc-400">
                <span>{{ $exam->created_at->format('M d, Y • H:i') }}</span>
                <span>•</span>
                <span class="px-2 py-0.5 rounded-md bg-zinc-800 border border-zinc-700 text-xs font-medium">
                    {{ $exam->difficulty }}
                </span>
                <span>•</span>
                <span>{{ $exam->type }}</span>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <select wire:model.live="exportTemplate" class="bg-zinc-900/50 border border-zinc-700 rounded-xl px-3 py-2 text-sm text-zinc-300 focus:border-zinc-600 focus:ring-0 transition-colors appearance-none">
                <option value="zycbt">ZyCBT</option>
                <option value="format-b">Format Soal B</option>
            </select>
            @if($exportTemplate === 'format-b')
            <input 
                wire:model="classRoman" 
                type="text" 
                class="w-24 bg-zinc-900/50 border border-zinc-700 rounded-xl px-3 py-2 text-sm text-zinc-300 placeholder-zinc-600 focus:border-zinc-600 focus:ring-0 transition-colors" 
                placeholder="Class (X)"
            >
            @endif
            <button 
                wire:click="exportExcel" 
                class="inline-flex items-center justify-center gap-2 px-4 py-2 border border-zinc-700 rounded-xl text-sm font-medium text-zinc-300 hover:bg-zinc-800 hover:text-white transition-colors"
            >
                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export to Excel
            </button>
        </div>
    </div>

    <!-- Questions List -->
    <div class="grid gap-6">
        @foreach($exam->questions as $index => $q)
            <div class="group p-6 rounded-2xl border border-zinc-800 bg-zinc-900/30 hover:border-zinc-700 transition-colors">
                <div class="flex items-start gap-4">
                    <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-zinc-800 flex items-center justify-center text-sm font-bold text-zinc-400">
                        {{ $index + 1 }}
                    </span>
                    <div class="flex-1 space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="text-base font-medium text-zinc-200 leading-relaxed">{{ $q['question'] }}</h3>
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
