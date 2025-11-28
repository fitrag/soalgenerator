<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('public/format-soal.xlsx');
$worksheet = $spreadsheet->getActiveSheet();

foreach ($worksheet->getRowIterator() as $row) {
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(FALSE);
    $cells = [];
    foreach ($cellIterator as $cell) {
        $cells[] = $cell->getValue();
    }
    
    // Check if this row looks like a header
    $rowString = implode(',', array_map(fn($c) => (string)$c, $cells));
    if (stripos($rowString, 'Soal') !== false || stripos($rowString, 'Tanya') !== false || stripos($rowString, 'Question') !== false) {
        echo "Found Header Candidate at Row " . $row->getRowIndex() . ":\n";
        print_r($cells);
        break;
    }
}
