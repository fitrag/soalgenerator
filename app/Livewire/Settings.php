<?php

namespace App\Livewire;

use App\Models\Setting;
use Livewire\Component;

class Settings extends Component
{
    public $siteTitle;
    public $apiKeys;
    public $defaultModel;
    public $availableModels = [];
    public $saved = false;

    public function mount()
    {
        $this->siteTitle = Setting::get('site_title', 'AI Exam Generator');
        $this->apiKeys = Setting::get('gemini_api_keys', '');
        $this->defaultModel = Setting::get('default_model', 'gemini-2.0-flash');

        if ($this->apiKeys) {
            $keys = preg_split('/[\n,]+/', $this->apiKeys);
            $keys = array_filter(array_map('trim', $keys));
            
            $gemini = new \App\Services\GeminiService();
            $this->availableModels = $gemini->listModels($keys);
        } else {
            $this->availableModels = [
                ['id' => 'gemini-2.0-flash', 'name' => 'Gemini 2.0 Flash'],
            ];
        }
    }

    public function save()
    {
        $this->validate([
            'siteTitle' => 'required|string|max:255',
            'apiKeys' => 'nullable|string',
            'defaultModel' => 'required|string',
        ]);

        Setting::set('site_title', $this->siteTitle);
        Setting::set('gemini_api_keys', $this->apiKeys);
        Setting::set('default_model', $this->defaultModel);

        $this->saved = true;
        
        // Reset saved message after 3 seconds
        $this->dispatch('setting-saved');
    }

    public function render()
    {
        return view('livewire.settings')->layout('layouts.admin');
    }
}
