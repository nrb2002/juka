<?php

require_once __DIR__ . '/vendor/autoload.php';

$packages = [
    'Dompdf' => class_exists(\Dompdf\Dompdf::class),
    'PDF Parser' => class_exists(\Smalot\PdfParser\Parser::class),
    'PHPWord' => class_exists(\PhpOffice\PhpWord\IOFactory::class),
];

header('Content-Type: text/plain; charset=utf-8');

foreach ($packages as $name => $loaded) {
    echo $name . ': ' . ($loaded ? 'OK' : 'NON CHARGÉ') . PHP_EOL;
}

