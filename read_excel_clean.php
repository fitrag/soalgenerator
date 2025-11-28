<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('public/format-soal.xlsx');
$worksheet = $spreadsheet->getActiveSheet();

echo "Row 1: " . implode(" | ", $worksheet->toArray()[0]) . "\n";
echo "Row 2: " . implode(" | ", $worksheet->toArray()[1]) . "\n";
echo "Row 3: " . implode(" | ", $worksheet->toArray()[2]) . "\n";
echo "Row 4: " . implode(" | ", $worksheet->toArray()[3]) . "\n";
