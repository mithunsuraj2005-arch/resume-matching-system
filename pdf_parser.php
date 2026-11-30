<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Smalot\PdfParser\Parser;

function extractPdfText($filePath)
{
    try {

        $parser = new Parser();

        $pdf = $parser->parseFile($filePath);

        $text = $pdf->getText();

        return trim($text);

    } catch (Exception $e) {

        return false;
    }
}