<?php
declare(strict_types=1);

/**
 * Cliente mínimo de la API REST (PostgREST) de Supabase.
 * Siempre devuelve ['error' => bool, 'mensaje' => string, 'datos' => array].
 */
final class Supabase
{
    public static function consultar(
        string $tabla,
        string $metodo = 'GET',
        array $datos = [],
        string $filtros = ''
    ): array {
        $metodo = strtoupper($metodo);

        // Seguridad: PATCH y DELETE sin filtro afectarían a toda la tabla.
        if (in_array($metodo, ['PATCH', 'DELETE'], true) && $filtros === '') {
            return self::fallo('Operación rechazada: falta el filtro del registro.');
        }

        $url = rtrim(SUPABASE_URL, '/') . '/rest/v1/' . $tabla;

        if ($filtros !== '') {
            $url .= '?' . $filtros;
        } elseif ($metodo === 'GET') {
            $url .= '?select=*';
        }

        $cabeceras = [
            'apikey: ' . SUPABASE_KEY,
            'Content-Type: application/json',
            'Accept: application/json',
            'Prefer: return=representation',
        ];

        // Las claves secretas nuevas van sólo en apikey. La clave JWT antigua
        // service_role también necesita Authorization para aplicar su rol elevado.
        if (SUPABASE_USA_CLAVE_SECRETA && str_starts_with(SUPABASE_KEY, 'eyJ')) {
            $cabeceras[] = 'Authorization: Bearer ' . SUPABASE_KEY;
        }

        $opciones = [
            'http' => [
                'method'        => $metodo,
                'header'        => implode("\r\n", $cabeceras),
                'ignore_errors' => true,
                'timeout'       => 20,
            ],
        ];

        if (in_array($metodo, ['POST', 'PATCH'], true)) {
            $opciones['http']['content'] = json_encode($datos, JSON_UNESCAPED_UNICODE);
        }

        $respuesta = @file_get_contents($url, false, stream_context_create($opciones));

        if ($respuesta === false) {
            $detalle = error_get_last();

            return self::fallo($detalle['message'] ?? 'No se pudo conectar con Supabase.');
        }

        // PHP 8.4+ ofrece una función; en versiones anteriores existe la variable mágica.
        $cabecerasRespuesta = function_exists('http_get_last_response_headers')
            ? (http_get_last_response_headers() ?? [])
            : ($http_response_header ?? []);

        $codigoHTTP = 0;

        if (isset($cabecerasRespuesta[0])
            && preg_match('/\s(\d{3})(\s|$)/', (string)$cabecerasRespuesta[0], $coincidencia)) {
            $codigoHTTP = (int)$coincidencia[1];
        }

        $resultado = json_decode($respuesta, true);

        if ($codigoHTTP < 200 || $codigoHTTP >= 300) {
            $mensaje = is_array($resultado)
                ? (string)($resultado['message'] ?? $resultado['details'] ?? $respuesta)
                : $respuesta;

            return self::fallo($mensaje);
        }

        return [
            'error'   => false,
            'mensaje' => 'Operación realizada correctamente.',
            'datos'   => is_array($resultado) ? $resultado : [],
        ];
    }

    private static function fallo(string $mensaje): array
    {
        return ['error' => true, 'mensaje' => $mensaje, 'datos' => []];
    }
}
