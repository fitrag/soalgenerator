<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuestionsExport implements FromArray, WithHeadings, WithStyles
{
    protected $questions;
    protected $topic;

    public function __construct(array $questions, string $topic)
    {
        $this->questions = $questions;
        $this->topic = $topic;
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;

        foreach ($this->questions as $q) {
            // Question Row
            // A: No, B: Jenis, C: Kode, D: Isi, E: Status, F: Kesulitan
            $rows[] = [
                $no,
                'SOAL',
                'Q',
                $q['question'],
                null,
                $q['difficulty'] ?? 1
            ];

            // Answer Rows
            $options = ['A', 'B', 'C', 'D', 'E'];
            foreach ($q['answers'] as $index => $answer) {
                $rows[] = [
                    null,
                    'JAWABAN',
                    'A', // Kode jawaban selalu A sesuai request
                    $answer['text'],
                    $answer['correct'] ? 1 : 0,
                    null
                ];
            }
            
            $no++;
        }

        return $rows;
    }

    public function headings(): array
    {
        // We need to match the template headers exactly if possible, 
        // but since we are generating a new file, we can just use the standard headers we found.
        // Row 1-4 are metadata, Row 5 is header.
        // Maatwebsite export usually starts at Row 1.
        // To match the template exactly, we might need a custom view or complex array.
        // For now, let's replicate the header structure roughly.
        
        return [
            ['Form Import Soal berdasarkan Topik yang dipilih (Import tidak menerima gambar)'],
            ['Cell yang berwarna kuning tidak perlu diisi'],
            ['Jawaban Salah statusnya 0'],
            ['Jawaban benar statusnya 1'],
            ['No', 'Jenis', 'Kode', 'Isi', 'Status Jawaban', 'Tingkat kesulitan Soal']
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            5 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFFFFF00']]],
        ];
    }
}
