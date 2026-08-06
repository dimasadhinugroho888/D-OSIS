<?php
/**
 * Helper Export Data (Excel & PDF)
 */

/**
 * Export ke Excel (format tab-separated, kompatibel Excel).
 */
function export_excel($filename, $headers, $rows)
{
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $out = "\xEF\xBB\xBF"; // BOM UTF-8
    $out .= implode("\t", array_map(fn($h) => str_replace(["\r", "\n", "\t"], ' ', (string)$h), $headers)) . "\r\n";

    foreach ($rows as $row) {
        $cells = [];
        foreach ($row as $value) {
            $value = (string)$value;
            $value = str_replace(["\r", "\n"], ' ', $value);
            $cells[] = str_replace("\t", ' ', $value);
        }
        $out .= implode("\t", $cells) . "\r\n";
    }

    echo $out;
    exit;
}

/**
 * Export ke CSV (standar, pemisah koma).
 */
function export_csv($filename, $headers, $rows)
{
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $headers);
    foreach ($rows as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

/**
 * Export data ke PDF.
 *
 * @param string $filename Nama file yang diunduh.
 * @param string $title    Judul dokumen.
 * @param array  $headers  Header kolom.
 * @param array  $rows     Data baris.
 */
function export_pdf($filename, $title, $headers, $rows, $meta = [])
{
    $pdf = new PdfExport('P');
    $pdf->AddPage();
    $pdf->SetFont('', 'B', 14);
    $pdf->Cell(0, 8, $title, 0, 1, 'C');

    if (!empty($meta)) {
        $pdf->SetFont('', '', 9);
        foreach ($meta as $label => $value) {
            $pdf->Cell(0, 5, $label . ': ' . $value, 0, 1, 'C');
        }
    }

    $pdf->Ln(5);

    // Header tabel
    $pageWidth = $pdf->GetPageWidth() - $pdf->lMargin - $pdf->rMargin;
    $colWidth = count($headers) > 0 ? $pageWidth / count($headers) : $pageWidth;

    $pdf->SetFont('', 'B', 9);
    $pdf->SetFillColor(220, 38, 38);
    $pdf->SetTextColor(255, 255, 255);
    foreach ($headers as $header) {
        $pdf->Cell($colWidth, 8, $header, 1, 0, 'C', true);
    }
    $pdf->Ln();
    $pdf->SetTextColor(0, 0, 0);

    // Body
    $pdf->SetFont('', '', 9);
    $fill = false;
    foreach ($rows as $index => $row) {
        if ($index > 0 && $index % 10 === 0) {
            $fill = !$fill;
        }
        $pdf->SetFillColor(249, 250, 251);
        foreach ($row as $cell) {
            $pdf->Cell($colWidth, 7, (string)$cell, 1, 0, 'L', $fill);
        }
        $pdf->Ln();
    }

    $pdf->Output($filename, 'D');
}

/**
 * Minimal PDF Generator (tanpa library eksternal).
 * Mendukung A4, teks, garis, dan tabel sederhana.
 */
class PdfExport
{
    public $lMargin = 15;
    public $rMargin = 15;
    public $tMargin = 15;

    private $pageWidth = 210;
    private $pageHeight = 297;
    private $orientation = 'P';

    private $fontSize = 10;
    private $fontBold = false;
    private $fontFamily = 'Helvetica';

    private $x = 0;
    private $y = 0;

    private $fillColor = [255, 255, 255];
    private $textColor = [0, 0, 0];
    private $drawColor = [0, 0, 0];

    private $pages = [];
    private $currentPage = 0;
    private $objects = [];

    public function __construct($orientation = 'P')
    {
        $this->orientation = $orientation;
        if ($orientation === 'L') {
            $this->pageWidth = 297;
            $this->pageHeight = 210;
        }
        $this->x = $this->lMargin;
        $this->y = $this->tMargin;
    }

    public function AddPage()
    {
        $this->pages[] = '';
        $this->currentPage = count($this->pages) - 1;
        $this->x = $this->lMargin;
        $this->y = $this->tMargin;
    }

    public function SetFont($family = 'Helvetica', $style = '', $size = 10)
    {
        $this->fontFamily = $family ?: 'Helvetica';
        $this->fontBold = str_contains(strtoupper($style), 'B');
        $this->fontSize = (float)$size;
    }

    public function SetFillColor($r, $g, $b)
    {
        $this->fillColor = [(int)$r, (int)$g, (int)$b];
    }

    public function SetTextColor($r, $g, $b)
    {
        $this->textColor = [(int)$r, (int)$g, (int)$b];
    }

    public function SetDrawColor($r, $g, $b)
    {
        $this->drawColor = [(int)$r, (int)$g, (int)$b];
    }

    public function SetX($x)
    {
        $this->x = (float)$x;
    }

    public function SetY($y)
    {
        $this->y = (float)$y;
        $this->x = $this->lMargin;
    }

    public function SetXY($x, $y)
    {
        $this->x = (float)$x;
        $this->y = (float)$y;
    }

    public function GetX()
    {
        return $this->x;
    }

    public function GetY()
    {
        return $this->y;
    }

    public function GetPageWidth()
    {
        return $this->pageWidth;
    }

    public function GetPageHeight()
    {
        return $this->pageHeight;
    }

    public function Ln($h = null)
    {
        $this->y += $h === null ? $this->fontSize * 0.5 : (float)$h;
        $this->x = $this->lMargin;
        $this->checkPageBreak();
    }

    public function GetStringWidth($txt)
    {
        $size = $this->fontSize * 0.3528; // pt ke mm
        $factor = $this->fontBold ? 0.56 : 0.5;
        return strlen(trim((string)$txt)) * $size * $factor;
    }

    /**
     * Cek apakah perlu pindah halaman.
     */
    private function checkPageBreak()
    {
        if ($this->y > $this->pageHeight - 20) {
            $this->AddPage();
            $this->y = $this->tMargin;
        }
    }

    /**
     * Menampilkan teks bebas.
     */
    public function Text($x, $y, $txt)
    {
        $stream = "BT /F1 " . sprintf('%.1F', $this->fontSize) . " Tf " .
            sprintf('%.2F', $x) . ' ' . sprintf('%.2F', $this->pageHeight - $y) . " Td (" .
            $this->escapeText($txt) . ") Tj ET\n";
        $this->pages[$this->currentPage] .= $stream;
    }

    /**
     * Gambar sel / kotak dengan teks.
     */
    public function Cell($w, $h, $txt = '', $border = 0, $ln = 0, $align = 'L', $fill = false)
    {
        $w = (float)$w;
        $h = (float)$h;
        $txt = (string)$txt;
        $pageWidth = $this->pageWidth - $this->rMargin;

        if ($w == 0) {
            $w = $pageWidth - $this->x;
        }

        $stream = '';

        if ($fill) {
            $stream .= sprintf('%.2F', $this->fillColor[0]) . ' ' . sprintf('%.2F', $this->fillColor[1]) . ' ' .
                sprintf('%.2F', $this->fillColor[2]) . " rg " .
                sprintf('%.2F', $this->x) . ' ' . sprintf('%.2F', $this->pageHeight - $this->y - $h) . ' ' .
                sprintf('%.2F', $w) . ' ' . sprintf('%.2F', $h) . " re f\n";
        }

        if ($border) {
            $stream .= sprintf('%.2F', $this->drawColor[0]) . ' ' . sprintf('%.2F', $this->drawColor[1]) . ' ' .
                sprintf('%.2F', $this->drawColor[2]) . " RG " .
                sprintf('%.2F', $this->x) . ' ' . sprintf('%.2F', $this->pageHeight - $this->y - $h) . ' ' .
                sprintf('%.2F', $w) . ' ' . sprintf('%.2F', $h) . " re S\n";
        }

        if ($txt !== '') {
            $tw = $this->GetStringWidth($txt);
            $cellPad = 1.5;
            $maxW = max($w - ($cellPad * 2), 0.1);

            if ($tw > $maxW) {
                // Trim teks agar muat
                while ($tw > $maxW && strlen($txt) > 1) {
                    $txt = substr($txt, 0, -1);
                    $tw = $this->GetStringWidth($txt);
                }
                $txt .= '...';
                $tw = $this->GetStringWidth($txt);
            }

            $alignX = $this->x + $cellPad;
            if ($align === 'C') {
                $alignX = $this->x + ($w - $tw) / 2;
            } elseif ($align === 'R') {
                $alignX = $this->x + $w - $tw - $cellPad;
            }

            $textY = $this->y + ($h / 2) + ($this->fontSize * 0.3528 * 0.35);

            $stream .= "BT /F1 " . sprintf('%.1F', $this->fontSize) . " Tf " .
                sprintf('%.2F', $this->textColor[0]) . ' ' . sprintf('%.2F', $this->textColor[1]) . ' ' .
                sprintf('%.2F', $this->textColor[2]) . " rg " .
                sprintf('%.2F', $alignX) . ' ' . sprintf('%.2F', $this->pageHeight - $textY) . " Td (" .
                $this->escapeText($txt) . ") Tj ET\n";
        }

        $this->pages[$this->currentPage] .= $stream;

        if ($ln > 0) {
            $this->x = $this->lMargin;
            $this->y += $h;
            $this->checkPageBreak();
        } else {
            $this->x += $w;
        }
    }

    /**
     * Garis.
     */
    public function Line($x1, $y1, $x2, $y2)
    {
        $stream = sprintf('%.2F', $this->drawColor[0]) . ' ' . sprintf('%.2F', $this->drawColor[1]) . ' ' .
            sprintf('%.2F', $this->drawColor[2]) . " RG " .
            sprintf('%.2F', $x1) . ' ' . sprintf('%.2F', $this->pageHeight - $y1) . ' m ' .
            sprintf('%.2F', $x2) . ' ' . sprintf('%.2F', $this->pageHeight - $y2) . " l S\n";
        $this->pages[$this->currentPage] .= $stream;
    }

    /**
     * Lingkaran sederhana.
     */
    public function Circle($x, $y, $r)
    {
        $stream = sprintf('%.2F', $this->drawColor[0]) . ' ' . sprintf('%.2F', $this->drawColor[1]) . ' ' .
            sprintf('%.2F', $this->drawColor[2]) . " RG " .
            sprintf('%.2F', $x) . ' ' . sprintf('%.2F', $this->pageHeight - $y) . ' ' .
            sprintf('%.2F', $r) . " 0 360 arc S\n";
        $this->pages[$this->currentPage] .= $stream;
    }

    private function escapeText($txt)
    {
        $txt = str_replace('\\', '\\\\', $txt);
        $txt = str_replace('(', '\\(', $txt);
        $txt = str_replace(')', '\\)', $txt);
        $txt = str_replace("\r", '', $txt);
        $txt = str_replace("\n", ' ', $txt);
        return $txt;
    }

    /**
     * Hasilkan output PDF sebagai string.
     */
    public function outputString()
    {
        $n = 3;
        $offsets = [];

        // Objek 1: Catalog
        $objects = [];
        $objects[1] = "1 0 obj\n<</Type /Catalog /Pages 2 0 R>>\nendobj\n";

        // Objek 2: Pages
        $children = '';
        $pageObjId = 4; // Halaman mulai dari objek 4
        $fontObjId = 3;
        foreach ($this->pages as $i => $content) {
            $children .= ($pageObjId + $i) . " 0 R ";
        }
        $objects[2] = "2 0 obj\n<</Type /Pages /Kids [" . trim($children) . "] /Count " . count($this->pages) . ">>\nendobj\n";

        // Objek 3: Font
        $objects[3] = "3 0 obj\n<</Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding>>\nendobj\n";

        // Objek 4..: Halaman + Content
        $streams = [];
        $currentId = $pageObjId;
        foreach ($this->pages as $i => $content) {
            $streams[$currentId] = "{$currentId} 0 obj\n<</Type /Page /Parent 2 0 R /MediaBox [0 0 {$this->pageWidth} {$this->pageHeight}] /Resources <</Font <</F1 3 0 R>>>> /Contents " . ($currentId + 1) . " 0 R>>\nendobj\n";
            $streams[$currentId + 1] = ($currentId + 1) . " 0 obj\n<</Length " . strlen($content) . ">>\nstream\n" . $content . "endstream\nendobj\n";
            $currentId += 2;
        }

        ksort($streams);
        $pdf = "%PDF-1.4\n";
        $offset = 0;
        foreach ($objects as $id => $obj) {
            $offsets[$id] = $offset;
            $pdf .= $obj;
            $offset += strlen($obj);
        }
        foreach ($streams as $id => $obj) {
            $offsets[$id] = $offset;
            $pdf .= $obj;
            $offset += strlen($obj);
        }

        $xrefStart = $offset;
        $count = count($offsets) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        foreach ($offsets as $id => $o) {
            $pdf .= sprintf("%010d 00000 n \n", $o);
        }
        $pdf .= "trailer\n<</Size {$count} /Root 1 0 R>>\nstartxref\n{$xrefStart}\n%%EOF\n";

        return $pdf;
    }

    /**
     * Output PDF (D = download, I = inline).
     */
    public function Output($name = 'export.pdf', $dest = 'D')
    {
        $data = $this->outputString();

        if ($dest === 'D') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $name . '"');
            header('Cache-Control: max-age=0');
            echo $data;
            exit;
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $name . '"');
        echo $data;
        exit;
    }
}
