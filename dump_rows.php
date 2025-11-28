<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('public/format-soal.xlsx');
$worksheet = $spreadsheet->getActiveSheet();

$data = [];
foreach ($worksheet->getRowIterator() as $row) {
    if ($row->getRowIndex() > 7) break;
    
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(FALSE);
    $cells = [];
    foreach ($cellIterator as $cell) {
        $val = $cell->getValue();
        if ($val !== null && $val !== '') {
            $cells[$cell->getColumn()] = $val;
        }
    }
    $data[$row->getRowIndex()] = $cells;
}

echo json_encode($data, JSON_PRETTY_PRINT);
