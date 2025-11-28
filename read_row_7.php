<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('public/format-soal.xlsx');
$worksheet = $spreadsheet->getActiveSheet();

$row7 = [];
foreach ($worksheet->getRowIterator(7, 7) as $row) {
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(FALSE);
    foreach ($cellIterator as $cell) {
        $row7[$cell->getColumn()] = $cell->getValue();
    }
}

echo json_encode($row7, JSON_PRETTY_PRINT);
