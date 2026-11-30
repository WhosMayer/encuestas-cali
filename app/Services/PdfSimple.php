<?php
declare(strict_types=1);

final class PdfSimple
{
    private const LINEAS_POR_PAGINA = 48;
    private const CARACTERES_POR_LINEA = 88;

    public static function crear(string $titulo, array $lineas): string
    {
        // Se convierte a Windows-1252 antes de partir las líneas para que
        // wordwrap cuente caracteres y no corte una letra con tilde a la mitad.
        // Cada línea lógica (por ejemplo, una visita) se mantiene completa en
        // la misma página; solo se divide si por sí sola no cabe en una página.
        $paginas = [[]];
        foreach ($lineas as $linea) {
            $texto = self::codificar((string) $linea);
            $partes = explode("\n", wordwrap($texto, self::CARACTERES_POR_LINEA, "\n", true));
            $actual = count($paginas) - 1;
            if ($paginas[$actual] && count($paginas[$actual]) + count($partes) > self::LINEAS_POR_PAGINA) {
                $paginas[++$actual] = [];
            }
            foreach ($partes as $parte) {
                if (count($paginas[$actual]) === self::LINEAS_POR_PAGINA) {
                    $paginas[++$actual] = [];
                }
                $paginas[$actual][] = $parte;
            }
        }
        $total = count($paginas);
        $tituloCodificado = self::codificar($titulo);

        $objetos = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
        ];
        $hijas = [];
        foreach ($paginas as $indice => $pagina) {
            $paginaId = 4 + $indice * 2;
            $contenidoId = $paginaId + 1;

            $contenido = "BT\n/F1 18 Tf\n" . self::texto($tituloCodificado, 50, 790) . "\n/F1 10 Tf\n";
            $y = 760;
            foreach ($pagina as $parte) {
                $contenido .= self::texto($parte, 50, $y) . "\n";
                $y -= 15;
            }
            if ($total > 1) {
                $pie = self::codificar('Página ' . ($indice + 1) . ' de ' . $total);
                $contenido .= self::texto($pie, 50, 25) . "\n";
            }
            $contenido .= "ET\n";

            $objetos[$paginaId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] '
                . "/Resources << /Font << /F1 3 0 R >> >> /Contents $contenidoId 0 R >>";
            $objetos[$contenidoId] = '<< /Length ' . strlen($contenido) . ">>\nstream\n" . $contenido . 'endstream';
            $hijas[] = "$paginaId 0 R";
        }
        $objetos[2] = '<< /Type /Pages /Kids [' . implode(' ', $hijas) . '] /Count ' . $total . ' >>';
        ksort($objetos);

        $pdf = "%PDF-1.4\n";
        $posiciones = [];
        foreach ($objetos as $numero => $objeto) {
            $posiciones[$numero] = strlen($pdf);
            $pdf .= "$numero 0 obj\n$objeto\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objetos) + 1) . "\n0000000000 65535 f \n";
        foreach ($posiciones as $posicion) {
            $pdf .= sprintf("%010d 00000 n \n", $posicion);
        }
        return $pdf . "trailer\n<< /Size " . (count($objetos) + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
    }

    private static function codificar(string $texto): string
    {
        $texto = str_replace(["\r", "\n"], ['', ' '], $texto);
        $convertido = iconv('UTF-8', 'Windows-1252//TRANSLIT', $texto);
        return $convertido === false ? $texto : $convertido;
    }

    private static function texto(string $texto, int $x, int $y): string
    {
        $texto = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $texto);
        return "1 0 0 1 $x $y Tm ($texto) Tj";
    }
}
