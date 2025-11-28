<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Exam;
use Illuminate\Support\Facades\DB;

class Statistics extends Component
{
    public function render()
    {
        $totalUsers = User::count();
        $totalExams = Exam::count();
        
        // Calculate total questions (since it's a JSON column, we iterate. 
        // For large datasets, we should store question_count in a separate column)
        $totalQuestions = Exam::all()->sum(function($exam) {
            return is_array($exam->questions) ? count($exam->questions) : 0;
        });

        $recentExams = Exam::with('user')
            ->latest()
            ->take(5)
            ->get();

        $topTopics = Exam::select('topic', DB::raw('count(*) as total'))
            ->groupBy('topic')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('livewire.statistics', [
            'totalUsers' => $totalUsers,
            'totalExams' => $totalExams,
            'totalQuestions' => $totalQuestions,
            'recentExams' => $recentExams,
            'topTopics' => $topTopics,
        ])->layout('layouts.admin');
    }
}
