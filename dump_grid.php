<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('public/format-soal.xlsx');
$worksheet = $spreadsheet->getActiveSheet();

$columns = range('A', 'J');
$rows = range(5, 8);

foreach ($rows as $r) {
    echo "Row $r:\n";
    foreach ($columns as $c) {
        $val = $worksheet->getCell($c . $r)->getValue();
        echo "  $c: " . str_replace("\n", " ", $val ?? 'NULL') . "\n";
    }
}
