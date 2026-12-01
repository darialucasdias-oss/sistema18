<?php
declare(strict_types=1);

final class ReporteController extends Controller
{
    public function listado(): void
    {
        View::render('reportes/listado', [
            'tituloPagina' => 'Reportes PDF',
            'menuActivo'   => 'reportes',
            'reportes'     => reportes_config(),
        ]);
    }

    /** GET: muestra el reporte imprimible. */
    public function ver(int $numero): void
    {
        $definicionReporte = reportes_config()[$numero];
        $modelo = new ReporteModel($numero);
        $datos = $modelo->datos();
        $emisiones = $modelo->emisiones();
        $errores = $datos['errores'];
        if ($emisiones['error']) {
            $errores[] = 'Historial de emisiones: ' . $emisiones['mensaje'];
        }

        $flash = $this->tomarFlash();
        $fuentes = $datos['fuentes'];
        $hashActual = $modelo->hashContenido($fuentes);
        $ultima = $emisiones['datos'][0] ?? null;

        View::render('reportes/reporte', [
            'numero'       => $numero,
            'nombre'       => $definicionReporte['nombre'],
            'modulosOrigen' => $definicionReporte['modulos'],
            'fuentes'      => $fuentes,
            'emisiones'    => $emisiones['datos'],
            'ultima'       => $ultima,
            'hashActual'   => $hashActual,
            'errores'      => $errores,
            'mensaje'      => ($flash['tipo'] ?? '') === 'ok' ? (string)$flash['mensaje'] : '',
            'token'        => Csrf::token(),
            'generado'     => date('d/m/Y H:i:s'),
        ], '');
    }

    /** POST: registra la emisión (hash SHA-256) del reporte. */
    public function emitir(int $numero): void
    {
        if (!Csrf::verificar($_POST['csrf_token'] ?? null)) {
            $this->flash('error', 'La sesión del formulario no es válida.');
            $this->redirigir(['ruta' => 'reporte', 'n' => $numero]);
        }

        $modelo = new ReporteModel($numero);
        $datos = $modelo->datos();

        if ($datos['errores']) {
            $this->flash('error', 'No se pudo emitir: error al leer los datos del reporte.');
            $this->redirigir(['ruta' => 'reporte', 'n' => $numero]);
        }

        $hash = $modelo->hashContenido($datos['fuentes']);
        $resultado = $modelo->registrarEmision(reportes_config()[$numero]['nombre'], $hash);

        $this->flash(
            $resultado['error'] ? 'error' : 'ok',
            $resultado['error'] ? 'No se pudo registrar la emisión: ' . $resultado['mensaje'] : 'Reporte emitido y hash SHA-256 registrado.'
        );
        $this->redirigir(['ruta' => 'reporte', 'n' => $numero]);
    }
}
