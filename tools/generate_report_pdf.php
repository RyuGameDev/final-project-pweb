<?php

$source = __DIR__ . '/../Tubes_PWeb_01_SistemPeminjamanBarang.md';
$target = __DIR__ . '/../Tubes_PWeb_01_SistemPeminjamanBarang.pdf';

$raw = file_get_contents($source);
if ($raw === false) {
    fwrite(STDERR, "Source not found\n");
    exit(1);
}

$raw = preg_replace('/^---[\s\S]*?---\s*/', '', $raw);
$lines = preg_split('/\R/', $raw);

$content = [];
foreach ($lines as $line) {
    $line = trim($line);

    if ($line === '') {
        $content[] = ['text' => '', 'size' => 11, 'bold' => false];
        continue;
    }

    if (str_starts_with($line, '# ')) {
        $content[] = ['text' => strtoupper(substr($line, 2)), 'size' => 16, 'bold' => true];
        continue;
    }

    if (str_starts_with($line, '## ')) {
        $content[] = ['text' => substr($line, 3), 'size' => 14, 'bold' => true];
        continue;
    }

    if (str_starts_with($line, '### ')) {
        $content[] = ['text' => substr($line, 4), 'size' => 12, 'bold' => true];
        continue;
    }

    if (str_starts_with($line, '|')) {
        $line = trim($line, '| ');
        if (preg_match('/^-+\|/', $line) || preg_match('/^\s*-+\s*$/', str_replace(['|', ':'], '', $line))) {
            continue;
        }
        $line = preg_replace('/\s*\|\s*/', ' | ', $line);
    }

    $line = preg_replace('/^-\s+/', chr(149) . ' ', $line);
    $line = preg_replace('/`([^`]+)`/', '$1', $line);
    $line = preg_replace('/\*\*([^*]+)\*\*/', '$1', $line);

    $content[] = ['text' => $line, 'size' => 11, 'bold' => false];
}

function wrap_pdf_text(string $text, int $maxChars): array
{
    if ($text === '') {
        return [''];
    }

    $words = preg_split('/\s+/', $text);
    $rows = [];
    $row = '';

    foreach ($words as $word) {
        $candidate = $row === '' ? $word : $row . ' ' . $word;
        if (strlen($candidate) > $maxChars && $row !== '') {
            $rows[] = $row;
            $row = $word;
        } else {
            $row = $candidate;
        }
    }

    if ($row !== '') {
        $rows[] = $row;
    }

    return $rows;
}

function pdf_escape(string $text): string
{
    $text = str_replace(["\r", "\n", "\t"], ' ', $text);
    $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    return $text;
}

$pages = [];
$current = [];
$y = 780;
$left = 54;
$maxChars = 96;

foreach ($content as $item) {
    $wrapped = wrap_pdf_text($item['text'], $maxChars);
    $lineHeight = $item['size'] + 5;

    foreach ($wrapped as $row) {
        if ($y < 54) {
            $pages[] = $current;
            $current = [];
            $y = 780;
        }

        $current[] = [
            'x' => $left,
            'y' => $y,
            'text' => $row,
            'size' => $item['size'],
            'font' => $item['bold'] ? 'F2' : 'F1',
        ];
        $y -= $lineHeight;
    }

    if ($item['size'] >= 14) {
        $y -= 4;
    }
}

if ($current) {
    $pages[] = $current;
}

$objects = [];
$objects[] = "<< /Type /Catalog /Pages 2 0 R >>";
$objects[] = '';
$fontRegularId = 3;
$fontBoldId = 4;
$objects[] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
$objects[] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";

$pageObjectIds = [];
$contentObjectIds = [];

foreach ($pages as $pageIndex => $pageLines) {
    $pageId = count($objects) + 1;
    $contentId = $pageId + 1;
    $pageObjectIds[] = $pageId;
    $contentObjectIds[] = $contentId;

    $objects[] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 {$fontRegularId} 0 R /F2 {$fontBoldId} 0 R >> >> /Contents {$contentId} 0 R >>";

    $stream = "BT\n";
    foreach ($pageLines as $line) {
        $stream .= "/{$line['font']} {$line['size']} Tf {$line['x']} {$line['y']} Td (" . pdf_escape($line['text']) . ") Tj\n";
        $stream .= "-{$line['x']} -{$line['y']} Td\n";
    }
    $pageNumber = $pageIndex + 1;
    $pageCount = count($pages);
    $stream .= "/F1 9 Tf 280 28 Td (Halaman {$pageNumber} dari {$pageCount}) Tj\n";
    $stream .= "ET";

    $objects[] = "<< /Length " . strlen($stream) . " >>\nstream\n{$stream}\nendstream";
}

$kids = implode(' ', array_map(fn($id) => "{$id} 0 R", $pageObjectIds));
$objects[1] = "<< /Type /Pages /Kids [{$kids}] /Count " . count($pages) . " >>";

$pdf = "%PDF-1.4\n";
$offsets = [0];

foreach ($objects as $index => $object) {
    $objectNumber = $index + 1;
    $offsets[$objectNumber] = strlen($pdf);
    $pdf .= "{$objectNumber} 0 obj\n{$object}\nendobj\n";
}

$xref = strlen($pdf);
$pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
$pdf .= "0000000000 65535 f \n";

for ($i = 1; $i <= count($objects); $i++) {
    $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
}

$pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
$pdf .= "startxref\n{$xref}\n%%EOF";

file_put_contents($target, $pdf);
echo "Generated {$target}\n";
