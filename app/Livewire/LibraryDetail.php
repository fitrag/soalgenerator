<?php

namespace App\Livewire;

use App\Models\Exam;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\QuestionsExport;
use Illuminate\Support\Str;

class LibraryDetail extends Component
{
    public Exam $exam;
    public $exportTemplate = 'zycbt';
    public $classRoman = '';

    public function mount(Exam $exam)
    {
        $this->exam = $exam;
        
        // Ensure user owns the exam
        if ($this->exam->user_id != auth()->id()) {
            abort(403);
        }
    }

    public function exportExcel()
    {
        $filename = 'soal-' . Str::slug($this->exam->topic) . '.xlsx';

        if ($this->exportTemplate === 'format-b') {
            return Excel::download(
                new \App\Exports\FormatBExport($this->exam->questions, $this->classRoman), 
                $filename
            );
        }

        return Excel::download(
            new QuestionsExport($this->exam->questions, $this->exam->topic), 
            $filename
        );
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.library-detail');
    }
}
