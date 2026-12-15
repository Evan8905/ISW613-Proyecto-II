<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteCsvService
{
    /**
     * Genera y descarga un reporte CSV mediante flujo continuo.
     */
    public function descargar(
        string $nombreArchivo,
        array $encabezados,
        iterable $resultados,
        callable $transformar
    ): StreamedResponse {

        return response()->streamDownload(
            function () use ($encabezados, $resultados, $transformar) {

                $archivo = fopen('php://output', 'w');

                if ($archivo === false) {
                    throw new \RuntimeException(
                        'No se pudo generar el archivo CSV.'
                    );
                }

                try {

                    // Codificacion UTF-8 compatible con Excel.
                    fwrite($archivo, "\xEF\xBB\xBF");

                    // Escribe los encabezados.
                    fputcsv($archivo, $encabezados, ',', '"', '');

                    // Escribe los resultados.
                    foreach ($resultados as $resultado) {

                        $fila = $transformar($resultado);

                        $fila = array_map(
                            fn ($valor) => $this->neutralizarCelda($valor),
                            $fila
                        );

                        fputcsv($archivo, $fila, ',', '"', '');
                    }

                } finally {

                    fclose($archivo);

                }
            },
            $nombreArchivo,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'no-store',
            ]
        );
    }

    /**
     * Previene la interpretacion de formulas en archivos CSV.
     */
    private function neutralizarCelda(mixed $valor): mixed
    {
        if ($valor === null) {
            return '';
        }

        if (!is_string($valor)) {
            return $valor;
        }

        if (preg_match('/^(?:[\x00-\x20]*[=+\-@]|[\t\r\n])/u', $valor)) {

            return "'" . $valor;

        }

        return $valor;
    }
}