<?php

namespace App\Support;

/**
 * Generador de PDF muy sencillo (sin librerías externas).
 * Soporta títulos, texto y tablas con varias páginas, en tamaño A4.
 */
class SimplePdf
{
    private float $w = 595.28;
    private float $h = 841.89;
    private float $m = 40;
    private array $pages = [];
    private float $y = 0;

    public function __construct()
    {
        $this->newPage();
    }

    private function newPage(): void
    {
        $this->pages[] = '';
        $this->y = $this->h - $this->m;
    }

    private function add(string $ops): void
    {
        $this->pages[count($this->pages) - 1] .= $ops . "\n";
    }

    private function esc(string $t): string
    {
        $t = mb_convert_encoding($t, 'Windows-1252', 'UTF-8');

        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $t);
    }

    private function ensure(float $needed): void
    {
        if ($this->y - $needed < $this->m + 20) {
            $this->newPage();
        }
    }

    public function text(string $t, float $size = 10, bool $bold = false, float $gap = 6): void
    {
        $this->ensure($size + $gap);

        $this->add(sprintf(
            'BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET',
            $bold ? 'F2' : 'F1',
            $size,
            $this->m,
            $this->y - $size,
            $this->esc($t)
        ));

        $this->y -= $size + $gap;
    }

    public function space(float $points = 10): void
    {
        $this->y -= $points;
    }

    public function table(array $headers, array $widths, array $rows): void
    {
        $this->drawRow($headers, $widths, true);

        foreach ($rows as $row) {
            if ($this->y - 18 < $this->m + 20) {
                $this->newPage();
                $this->drawRow($headers, $widths, true);
            }

            $this->drawRow($row, $widths, false);
        }
    }

    private function drawRow(array $cells, array $widths, bool $head): void
    {
        $rowH = 18;
        $total = array_sum($widths);
        $size = 9;

        if ($head) {
            $this->add(sprintf(
                '0.86 0.90 0.85 rg %.2F %.2F %.2F %.2F re f 0 g',
                $this->m,
                $this->y - $rowH + 4,
                $total,
                $rowH
            ));
        }

        $x = $this->m;

        foreach (array_values($cells) as $i => $cell) {
            $width = $widths[$i] ?? 80;
            $max = max(1, (int) floor(($width - 8) / ($size * 0.52)));
            $cell = mb_strimwidth((string) $cell, 0, $max, '...');

            $this->add(sprintf(
                'BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET',
                $head ? 'F2' : 'F1',
                $size,
                $x + 4,
                $this->y - 10,
                $this->esc($cell)
            ));

            $x += $width;
        }

        $this->add(sprintf(
            '0.8 G %.2F %.2F m %.2F %.2F l S 0 G',
            $this->m,
            $this->y - $rowH + 4,
            $this->m + $total,
            $this->y - $rowH + 4
        ));

        $this->y -= $rowH;
    }

    public function output(): string
    {
        $n = count($this->pages);
        $out = "%PDF-1.4\n";
        $offsets = [];

        $obj = function (int $id, string $body) use (&$out, &$offsets) {
            $offsets[$id] = strlen($out);
            $out .= "{$id} 0 obj\n{$body}\nendobj\n";
        };

        $kids = '';
        for ($i = 0; $i < $n; $i++) {
            $kids .= (5 + 2 * $i) . ' 0 R ';
        }

        $obj(1, '<< /Type /Catalog /Pages 2 0 R >>');
        $obj(2, "<< /Type /Pages /Kids [{$kids}] /Count {$n} >>");
        $obj(3, '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>');
        $obj(4, '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>');

        foreach ($this->pages as $i => $content) {
            $content .= sprintf(
                "BT /F1 8 Tf %.2F 25 Td (%s) Tj ET\n",
                $this->m,
                $this->esc('ProyectoRefugio · Página ' . ($i + 1) . ' de ' . $n)
            );

            $obj(5 + 2 * $i, sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                $this->w,
                $this->h,
                6 + 2 * $i
            ));

            $obj(6 + 2 * $i, '<< /Length ' . strlen($content) . " >>\nstream\n" . $content . "endstream");
        }

        $size = 5 + 2 * $n;
        $xref = strlen($out);

        $out .= "xref\n0 {$size}\n0000000000 65535 f \n";

        for ($id = 1; $id < $size; $id++) {
            $out .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }

        $out .= "trailer\n<< /Size {$size} /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $out;
    }
}
