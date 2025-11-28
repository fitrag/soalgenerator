<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('public/format-soal.xlsx');
$worksheet = $spreadsheet->getActiveSheet();

$columns = ['A', 'B', 'C', 'D', 'E', 'F'];
$rows = range(6, 12);

foreach ($rows as $r) {
    echo "Row $r: ";
    $line = [];
    foreach ($columns as $c) {
        $val = $worksheet->getCell($c . $r)->getValue();
        $line[] = "$c=" . str_replace("\n", " ", $val ?? 'NULL');
    }
    echo implode(", ", $line) . "\n";
}
