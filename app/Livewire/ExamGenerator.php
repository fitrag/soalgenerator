<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\GeminiService;
use Illuminate\Support\Facades\Log;
use App\Models\Setting;

class ExamGenerator extends Component
{
    public $topic = '';
    public $count = 5;
    public $difficulty = 'Medium';
    public $type = 'Multiple Choice';
    public $model = 'gemini-2.0-flash';
    public $generatedQuestions = null;
    public $isLoading = false;
    public $error = null;

    protected $rules = [
        'topic' => 'required|min:3',
        'count' => 'required|integer|min:1|max:100',
    ];

    public function mount()
    {
        $this->model = Setting::get('default_model', 'gemini-2.0-flash');
    }

    public $currentExamId = null;

    // ... (existing code)

    public $generationProgress = '';

    public function generate(GeminiService $gemini)
    {
        set_time_limit(300); // Increase to 5 minutes for multiple requests
        $this->validate();
        $this->isLoading = true;
        $this->error = null;
        $this->generatedQuestions = null;
        $this->currentExamId = null;
        $this->generationProgress = 'Initializing...';

        $apiKey = Setting::get('gemini_api_keys');

        if (empty($apiKey)) {
            $this->error = "API Key not configured. Please contact administrator.";
            $this->isLoading = false;
            return;
        }

        // Split keys by newline or comma
        $keys = preg_split('/[\n,]+/', $apiKey);
        $keys = array_filter(array_map('trim', $keys));

        try {
            $totalNeeded = $this->count;
            $batchSize = 10; // Generate in batches of 10 to ensure accuracy
            $batches = ceil($totalNeeded / $batchSize);
            $allQuestions = [];

            for ($i = 0; $i < $batches; $i++) {
                $currentBatchNum = $i + 1;
                $msg = "Generating batch {$currentBatchNum} of {$batches}...";
                $this->generationProgress = $msg;
                $this->stream('progress', $msg, true);

                $remaining = $totalNeeded - count($allQuestions);
                $currentBatchSize = min($batchSize, $remaining);
                
                if ($currentBatchSize <= 0) break;

                $prompt = $this->buildPrompt($currentBatchSize);
                $response = $gemini->generateContent($keys, $this->model, $prompt);
                
                Log::info("Gemini Batch " . ($i + 1) . " Response:", $response);

                if (isset($response['candidates'][0]['content']['parts'][0]['text'])) {
                    $rawText = $response['candidates'][0]['content']['parts'][0]['text'];
                    $rawText = str_replace(['```json', '```'], '', $rawText);
                    $batchQuestions = json_decode($rawText, true);
                    
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        Log::error('JSON Parse Error Batch ' . ($i + 1) . ': ' . json_last_error_msg());
                        // Continue to next batch or fail? Let's try to continue but log error
                    } elseif (is_array($batchQuestions)) {
                        $allQuestions = array_merge($allQuestions, $batchQuestions);
                    }
                }
                
                // Optional: Add a small delay to avoid rate limits if using free tier heavily
                // usleep(500000); 
            }

            $this->generatedQuestions = $allQuestions;
            $this->generationProgress = 'Completed!';
            $this->stream('progress', 'Completed!', true);

            if (empty($this->generatedQuestions)) {
                $this->error = "Failed to generate any questions. Please check logs.";
            } else {
                // Create Exam record immediately (is_saved = false)
                $exam = \App\Models\Exam::create([
                    'user_id' => auth()->id(),
                    'topic' => $this->topic,
                    'type' => $this->type,
                    'difficulty' => $this->difficulty,
                    'questions' => $this->generatedQuestions,
                    'is_saved' => false,
                ]);
                $this->currentExamId = $exam->id;
                $this->dispatch('generation-completed');
            }

        } catch (\Exception $e) {
            $this->error = "Error: " . $e->getMessage();
            Log::error("Gemini Exception: " . $e->getMessage());
        } finally {
            $this->isLoading = false;
            $this->generationProgress = '';
        }
    }

    public $language = 'id';

    private function buildPrompt($count)
    {
        $langName = $this->language === 'id' ? 'Indonesia' : 'Inggris';
        
        return "Buatkan {$count} soal {$this->type} tentang '{$this->topic}' dengan tingkat kesulitan {$this->difficulty}. 
        
        Format output WAJIB JSON valid tanpa markdown formatting (seperti ```json).
        Struktur JSON harus seperti ini:
        [
            {
                \"question\": \"Teks pertanyaan\",
                \"difficulty\": 1, // 1=Mudah, 2=Sedang, 3=Sulit
                \"answers\": [
                    { \"text\": \"Pilihan A\", \"correct\": false },
                    { \"text\": \"Pilihan B\", \"correct\": true },
                    { \"text\": \"Pilihan C\", \"correct\": false },
                    { \"text\": \"Pilihan D\", \"correct\": false },
                    { \"text\": \"Pilihan E\", \"correct\": false }
                ]
            }
        ]
        
        Pastikan ada 5 pilihan jawaban (A-E) untuk Pilihan Ganda.
        Bahasa: {$langName}.
        PASTIKAN JUMLAH SOAL TEPAT {$count}. JANGAN KURANG DAN JANGAN LEBIH.";
    }

    public function downloadPdf()
    {
        // Placeholder for PDF if needed, but we are focusing on Excel
    }

    public $exportTemplate = 'zycbt';

    public $classRoman = '';

    public function exportExcel()
    {
        if (!$this->generatedQuestions) {
            return;
        }

        $filename = 'soal-' . \Illuminate\Support\Str::slug($this->topic) . '.xlsx';

        if ($this->exportTemplate === 'format-b') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\FormatBExport($this->generatedQuestions, $this->classRoman), 
                $filename
            );
        }

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\QuestionsExport($this->generatedQuestions, $this->topic), 
            $filename
        );
    }

    public function save()
    {
        if (!$this->currentExamId) {
            Log::warning('Save attempted but currentExamId is null');
            return;
        }

        $exam = \App\Models\Exam::find($this->currentExamId);
        
        if ($exam && $exam->user_id == auth()->id()) {
            $exam->update(['is_saved' => true]);
            $this->dispatch('exam-saved');
            Log::info('Exam saved to library', ['id' => $exam->id]);
        } else {
            Log::error('Save failed: Exam not found or unauthorized', [
                'currentExamId' => $this->currentExamId, 
                'exam_exists' => (bool)$exam,
                'user_id' => $exam ? $exam->user_id : null,
                'auth_id' => auth()->id()
            ]);
        }
    }

    public function render()
    {
        $apiKey = Setting::get('gemini_api_keys');

        return view('livewire.exam-generator', [
            'hasApiKey' => !empty($apiKey)
        ])->layout('layouts.admin');
    }
}
