<?php

namespace App\Support;

class PlainPdf
{
    public static function make(array $lines): string
    {
        $pages = [];
        $buffer = [];
        $y = 760;
        foreach ($lines as $line) {
            $text = self::ascii($line);
            if ($y < 48) {
                $pages[] = $buffer;
                $buffer = [];
                $y = 760;
            }
            $buffer[] = [$y, $text];
            $y -= 16;
        }
        if ($buffer === [] && $pages === []) {
            $buffer[] = [760, ''];
        }
        if ($buffer !== []) {
            $pages[] = $buffer;
        }

        $objects = [];
        $objects[] = '';
        $pageIds = [];
        $fontId = 3 + (count($pages) * 2);
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '';
        $next = 3;
        foreach ($pages as $page) {
            $contentId = $next + 1;
            $pageIds[] = $next;
            $stream = "BT\n/F1 11 Tf\n";
            foreach ($page as [$lineY, $text]) {
                $stream .= '1 0 0 1 48 ' . $lineY . " Tm\n(" . self::escape($text) . ") Tj\n";
            }
            $stream .= "ET";
            $objects[$next] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents ' . $contentId . ' 0 R /Resources << /Font << /F1 ' . $fontId . ' 0 R >> >> >>';
            $objects[$contentId] = '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
            $next += 2;
        }
        $kids = implode(' ', array_map(function ($id) {
            return $id . ' 0 R';
        }, $pageIds));
        $objects[2] = '<< /Type /Pages /Kids [' . $kids . '] /Count ' . count($pageIds) . ' >>';
        $objects[$fontId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        $max = $fontId;
        for ($id = 1; $id <= $max; $id++) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $objects[$id] . "\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . ($max + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($id = 1; $id <= $max; $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }
        $pdf .= "trailer\n<< /Size " . ($max + 1) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF";

        return $pdf;
    }

    private static function ascii($line): string
    {
        $text = preg_replace('/[^\x20-\x7E]/', '?', (string) $line);
        return substr($text, 0, 90);
    }

    private static function escape(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}
