<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Exam;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class Library extends Component
{
    public function delete($id)
    {
        $exam = Exam::where('user_id', Auth::id())->find($id);
        
        if ($exam) {
            $exam->delete();
        }
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $exams = Exam::where('user_id', Auth::id())
            ->where('is_saved', true)
            ->latest()
            ->get();

        return view('livewire.library', [
            'exams' => $exams
        ]);
    }
}
