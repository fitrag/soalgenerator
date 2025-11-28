<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class GeminiService
{
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function generateContent($apiKeys, $model, $prompt)
    {
        $keys = is_array($apiKeys) ? $apiKeys : [$apiKeys];
        $lastException = null;

        foreach ($keys as $key) {
            $key = trim($key);
            if (empty($key)) continue;

            try {
                $url = "{$this->baseUrl}/{$model}:generateContent?key={$key}";

                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->timeout(120)->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 8192,
                    ]
                ]);

                if ($response->successful()) {
                    return $response->json();
                }

                // If 429 (Too Many Requests) or 403 (Quota/Permission), try next key
                // Actually, for any non-success, we might want to try the next key, 
                // but specifically 4xx/5xx errors related to the key/quota.
                throw new \Exception('Gemini API Error (' . $response->status() . '): ' . $response->body());

            } catch (\Exception $e) {
                $lastException = $e;
                continue; // Try next key
            }
        }

        throw $lastException ?? new \Exception('No valid API keys provided or all keys failed.');
    }

    public function listModels($apiKeys)
    {
        $keys = is_array($apiKeys) ? $apiKeys : [$apiKeys];
        // Use the first key for caching purposes, or a hash of all keys
        $cacheKey = 'gemini_models_' . md5(implode(',', $keys));

        return Cache::remember($cacheKey, 3600, function () use ($keys) {
            foreach ($keys as $key) {
                $key = trim($key);
                if (empty($key)) continue;

                try {
                    $url = "{$this->baseUrl}?key={$key}";
                    $response = Http::get($url);

                    if ($response->successful()) {
                        $models = $response->json()['models'] ?? [];
                        $formattedModels = [];
                        
                        foreach ($models as $model) {
                            if (isset($model['supportedGenerationMethods']) && in_array('generateContent', $model['supportedGenerationMethods'])) {
                                $id = str_replace('models/', '', $model['name']);
                                $formattedModels[] = [
                                    'id' => $id,
                                    'name' => $model['displayName'] ?? $id
                                ];
                            }
                        }
                        
                        if (!empty($formattedModels)) {
                            return $formattedModels;
                        }
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            // Fallback list if all keys fail
            return [
                ['id' => 'gemini-1.5-flash', 'name' => 'Gemini 1.5 Flash'],
                ['id' => 'gemini-1.5-pro', 'name' => 'Gemini 1.5 Pro'],
                ['id' => 'gemini-pro', 'name' => 'Gemini Pro (1.0)'],
            ];
        });
    }
}
