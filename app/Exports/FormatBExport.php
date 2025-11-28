<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class FormatBExport implements FromArray, WithHeadings, ShouldAutoSize, WithTitle
{
    protected $questions;
    protected $classRoman;

    public function __construct(array $questions, string $classRoman = '')
    {
        $this->questions = $questions;
        $this->classRoman = $classRoman;
    }

    public function array(): array
    {
        $rows = [];
        $totalQuestions = count($this->questions);
        $bobot = $totalQuestions > 0 ? (100 / $totalQuestions) : 0;
        // Format bobot to 2 decimal places if needed, or just keep as float. 
        // Usually exams accept 2 decimals.
        $bobot = number_format($bobot, 2);

        foreach ($this->questions as $q) {
            $correctAnswer = '';
            $options = [];
            
            if (isset($q['answers']) && is_array($q['answers'])) {
                foreach ($q['answers'] as $idx => $ans) {
                    $options[] = $ans['text'];
                    if ($ans['correct']) {
                        $correctAnswer = chr(65 + $idx); // A, B, C, D, E
                    }
                }
            }

            // Pad options if less than 5
            while (count($options) < 5) {
                $options[] = '';
            }

            $rows[] = [
                $this->classRoman, // kls
                $bobot, // bobot
                $q['question'], // soal
                $options[0] ?? '', // opsi_a
                $options[1] ?? '', // opsi_b
                $options[2] ?? '', // opsi_c
                $options[3] ?? '', // opsi_d
                $options[4] ?? '', // opsi_e
                $correctAnswer // jawaban
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'kls', 
            'bobot', 
            'soal', 
            'opsi_a', 
            'opsi_b', 
            'opsi_c', 
            'opsi_d', 
            'opsi_e', 
            'jawaban'
        ];
    }

    public function title(): string
    {
        return 'data';
    }
}
