<div class="space-y-8">
    
    <!-- Header -->
    <div class="space-y-2">
        <h1 class="text-3xl font-bold tracking-tight text-white">Settings</h1>
        <p class="text-neutral-400">Manage your application configuration</p>
    </div>

    <!-- Settings Form -->
    <div class="max-w-3xl">
        <div class="rounded-2xl border border-neutral-800 bg-neutral-900/30 p-8 space-y-8">
            
            <!-- Site Title -->
            <div class="space-y-3">
                <label class="block text-sm font-medium text-neutral-300">Site Title</label>
                <input 
                    wire:model="siteTitle" 
                    type="text" 
                    class="w-full bg-neutral-900 border border-neutral-800 rounded-xl px-4 py-3 text-neutral-200 placeholder-neutral-600 focus:border-neutral-600 focus:ring-0 transition-colors" 
                    placeholder="AI Exam Generator"
                >
                @error('siteTitle') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- API Keys -->
            <div class="space-y-3">
                <label class="block text-sm font-medium text-neutral-300">Gemini API Keys</label>
                <p class="text-xs text-neutral-500 mb-2">Enter one API key per line. The system will automatically rotate through them.</p>
                <textarea 
                    wire:model="apiKeys" 
                    rows="5" 
                    class="w-full bg-neutral-900 border border-neutral-800 rounded-xl px-4 py-3 text-neutral-200 placeholder-neutral-600 focus:border-neutral-600 focus:ring-0 transition-colors resize-none font-mono text-sm" 
                    placeholder="AIzaSy..."
                ></textarea>
                @error('apiKeys') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
            </div>
            
            <!-- Default Model -->
            <div class="space-y-3">
                <label class="block text-sm font-medium text-neutral-300">Default AI Model</label>
                <select 
                    wire:model="defaultModel" 
                    class="w-full bg-neutral-900 border border-neutral-800 rounded-xl px-4 py-3 text-neutral-200 focus:border-neutral-600 focus:ring-0 transition-colors appearance-none"
                >
                    @foreach($availableModels as $model)
                        <option value="{{ $model['id'] }}">{{ $model['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Save Button -->
            <div class="flex items-center justify-between pt-4 border-t border-neutral-800">
                @if($saved)
                    <div class="flex items-center gap-2 text-sm text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Settings saved successfully
                    </div>
                @else
                    <div></div>
                @endif
                
                <button 
                    wire:click="save" 
                    wire:loading.attr="disabled"
                    class="inline-flex items-center px-6 py-2.5 border border-transparent text-sm font-semibold rounded-xl text-black bg-white hover:bg-neutral-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-neutral-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
                >
                    <span wire:loading.remove>Save Changes</span>
                    <span wire:loading class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Saving...
                    </span>
                </button>
            </div>

        </div>
    </div>

</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        @this.on('setting-saved', () => {
            setTimeout(() => {
                @this.set('saved', false);
            }, 3000);
        });
    });
</script>
