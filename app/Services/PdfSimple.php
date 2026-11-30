<?php
declare(strict_types=1);

final class PdfSimple
{
    public static function crear(string $titulo, array $lineas): string
    {
        $contenido = "BT\n/F1 18 Tf\n" . self::texto($titulo, 50, 790) . "\n/F1 10 Tf\n";
        $y = 760;
        foreach ($lineas as $linea) {
            foreach (explode("\n", wordwrap((string) $linea, 88, "\n", true)) as $parte) {
                if ($y < 45) {
                    break 2;
                }
                $contenido .= self::texto($parte, 50, $y) . "\n";
                $y -= 15;
            }
        }
        $contenido .= "ET\n";

        $objetos = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            5 => '<< /Length ' . strlen($contenido) . ">>\nstream\n" . $contenido . 'endstream',
        ];
        $pdf = "%PDF-1.4\n";
        $posiciones = [0];
        foreach ($objetos as $numero => $objeto) {
            $posiciones[$numero] = strlen($pdf);
            $pdf .= "$numero 0 obj\n$objeto\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objetos) + 1) . "\n0000000000 65535 f \n";
        foreach (array_keys($objetos) as $numero) {
            $pdf .= sprintf("%010d 00000 n \n", $posiciones[$numero]);
        }
        return $pdf . "trailer\n<< /Size " . (count($objetos) + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
    }

    private static function texto(string $texto, int $x, int $y): string
    {
        $texto = iconv('UTF-8', 'Windows-1252//TRANSLIT', $texto) ?: $texto;
        $texto = str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', '', ' '], $texto);
        return "1 0 0 1 $x $y Tm ($texto) Tj";
    }
}
