<?php
declare(strict_types=1);

final class EncuestasController
{
    public function atender(): void
    {
        $usuario = $_SESSION['usuario'] ?? null;
        $rol = $usuario['rol'] ?? null;
        $modulos = [
            'administrador' => 'dashboard',
            'ventanilla' => 'radicar',
            'encuestador' => 'mis-rutas',
            'calidad' => 'calidad',
            'enrutador' => 'bitacora',
        ];
        $permitidasPorRol = [
            'administrador' => ['dashboard', 'puntos', 'informe', 'ruta', 'ruta-pdf'],
            'ventanilla' => ['radicar', 'entregas', 'puntos', 'ruta', 'ruta-pdf'],
            'encuestador' => ['mis-rutas', 'puntos', 'ruta', 'ruta-pdf', 'encuesta'],
            'calidad' => ['calidad', 'revisar', 'puntos'],
            'enrutador' => ['bitacora', 'detalle', 'rutas', 'puntos', 'ruta', 'ruta-pdf'],
        ];
        $modulo = $modulos[$rol] ?? 'puntos';
        $pantalla = $usuario ? ($_GET['vista'] ?? $modulo) : 'acceso';
        $permitidas = $usuario ? ($permitidasPorRol[$rol] ?? ['puntos']) : ['acceso'];

        $datos = $errores = $solicitudes = $rutas = $pendientes = $encuestadores = $puntos = [];
        $metricas = $encuestas = $conteos = [];
        $detalle = $ruta = $contexto = $encuesta = null;
        $estadoFiltro = 'pendiente';
        $idRevision = 0;
        $mensaje = '';
        $notificacion = $_SESSION['notificacion'] ?? '';
        unset($_SESSION['notificacion']);
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $solicitudesModelo = new Solicitud();

        if (!in_array($pantalla, $permitidas, true)) {
            http_response_code(403);
            $pantalla = $usuario ? $modulo : 'acceso';
            $mensaje = 'Tu perfil no tiene acceso a esa pantalla.';
        }

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->validarCsrf();
                $accion = $_POST['accion'] ?? null;
                $sesion = new SesionController();

                if ($accion === 'salir' && $usuario) {
                    $sesion->salir();
                    $this->redirigir('./');
                }
                if ($accion === 'entrar' && !$usuario) {
                    if ($sesion->entrar($_POST)) {
                        $this->redirigir('./');
                    }
                    $mensaje = 'Autenticación fallida: verifica tu usuario y contraseña.';
                } elseif ($accion === 'radicar' && $rol === 'ventanilla' && $usuario['punto']) {
                    $pantalla = 'radicar';
                    [$datos, $errores] = validarSolicitud($_POST);
                    if (!$errores && $solicitudesModelo->existeDireccion($datos['direccion'])) {
                        $errores['direccion'] = 'Esta dirección ya tiene una solicitud registrada.';
                    }
                    if (!$errores) {
                        try {
                            $_SESSION['radicada'] = $solicitudesModelo->guardar($datos, $usuario);
                            $this->redirigir('?vista=radicar');
                        } catch (PDOException $error) {
                            if ($error->getCode() !== '23000') {
                                throw $error;
                            }
                            $errores['direccion'] = 'Esta dirección ya tiene una solicitud registrada.';
                        }
                    }
                } elseif ($accion === 'generar-ruta' && $rol === 'enrutador') {
                    $pantalla = 'rutas';
                    [$ids, $errorCarga] = validarCargaRuta($_POST['solicitudes'] ?? null);
                    $encuestadorId = filter_var($_POST['encuestador'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
                    $punto = filter_var($_POST['punto'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
                    $fechaRuta = is_string($_POST['fecha_ruta'] ?? null) ? $_POST['fecha_ruta'] : '';
                    if ($errorCarga) {
                        throw new DomainException($errorCarga);
                    }
                    if (!fechaRutaValida($fechaRuta)) {
                        throw new DomainException('Selecciona una fecha de ruta válida desde hoy en adelante.');
                    }
                    $rutaId = (new Ruta())->crear($ids, $encuestadorId, $punto, $fechaRuta, (int) $usuario['id']);
                    $_SESSION['notificacion'] = 'Hoja de ruta #' . $rutaId . ' generada correctamente.';
                    $this->redirigir('?vista=ruta&id=' . $rutaId);
                } elseif ($accion === 'entregar-ruta' && $rol === 'ventanilla' && $usuario['punto']) {
                    $rutaId = filter_var($_POST['ruta_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
                    if (!(new Ruta())->marcarEntregada($rutaId, (int) $usuario['punto'], (int) $usuario['id'])) {
                        throw new DomainException('La hoja no pertenece a este punto o ya fue entregada.');
                    }
                    $_SESSION['notificacion'] = 'Hoja de ruta #' . $rutaId . ' entregada al encuestador.';
                    $this->redirigir('?vista=entregas');
                } elseif ($accion === 'guardar-encuesta' && $rol === 'encuestador') {
                    $pantalla = 'encuesta';
                    $solicitudId = filter_var($_POST['solicitud_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
                    $contexto = (new Encuesta())->contexto($solicitudId, (int) $usuario['id']);
                    $motivo = $this->motivoSinEncuesta($contexto);
                    if ($motivo !== '') {
                        $mensaje = $motivo;
                        $pantalla = $modulo;
                        $contexto = null;
                    } else {
                        [$datos, $errores] = validarEncuesta($_POST, date('Y-m-d'));
                        if (!$errores) {
                            (new Encuesta())->guardar($datos, $solicitudId, (int) $usuario['id']);
                            $_SESSION['notificacion'] = 'Encuesta del radicado #' . $solicitudId . ' enviada a calidad.';
                            $this->redirigir('?vista=ruta&id=' . $contexto['ruta_id']);
                        }
                    }
                } elseif ($accion === 'calificar-encuesta' && $rol === 'calidad') {
                    $pantalla = 'revisar';
                    $idRevision = filter_var($_POST['encuesta_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
                    [$calificacion, $errorCalificacion] = validarCalificacion($_POST);
                    if ($errorCalificacion !== '') {
                        $mensaje = $errorCalificacion;
                    } elseif (!(new Encuesta())->calificar($idRevision, $calificacion['resultado'], $calificacion['observacion'], (int) $usuario['id'])) {
                        $mensaje = 'Esta encuesta ya tenía un resultado publicado.';
                    } else {
                        $_SESSION['notificacion'] = 'Resultado publicado: ' . RESULTADOS_CALIDAD[$calificacion['resultado']] . '.';
                        $this->redirigir('?vista=calidad');
                    }
                } elseif ($accion !== 'entrar') {
                    http_response_code(403);
                    exit('Tu perfil no tiene permiso para realizar esta acción.');
                }
            }

            // Pantallas que pueden devolver al usuario a su módulo si el registro no aplica.
            if ($pantalla === 'encuesta' && !$contexto) {
                $solicitudId = filter_input(INPUT_GET, 'solicitud', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
                $contexto = (new Encuesta())->contexto($solicitudId, (int) $usuario['id']);
                $motivo = $this->motivoSinEncuesta($contexto);
                if ($motivo !== '') {
                    $mensaje = $motivo;
                    $pantalla = $modulo;
                    $contexto = null;
                } else {
                    $datos = ['nombre_jefe' => $contexto['nombres'] . ' ' . $contexto['apellidos']];
                }
            } elseif ($pantalla === 'revisar') {
                $encuesta = (new Encuesta())->buscar($idRevision ?: $this->idSolicitado());
                if (!$encuesta) {
                    http_response_code(404);
                    $mensaje = 'No encontramos esa encuesta.';
                    $pantalla = 'calidad';
                }
            }

            if ($pantalla === 'calidad') {
                $estadoFiltro = in_array($_GET['estado'] ?? '', ['pendiente', 'apto', 'no_apto'], true) ? $_GET['estado'] : 'pendiente';
                $modeloEncuestas = new Encuesta();
                $encuestas = $modeloEncuestas->listar($estadoFiltro);
                $conteos = $modeloEncuestas->conteos();
            } elseif ($pantalla === 'bitacora') {
                $limites = is_string($fecha) ? limitesDia($fecha) : null;
                if ($limites) {
                    $solicitudes = $solicitudesModelo->delDia($limites);
                } else {
                    $fecha = '';
                    $mensaje = 'Selecciona una fecha válida.';
                }
            } elseif ($pantalla === 'detalle') {
                $fecha = is_string($fecha) && limitesDia($fecha) ? $fecha : date('Y-m-d');
                $id = $this->idSolicitado();
                $detalle = $id ? $solicitudesModelo->buscar($id) : null;
                if (!$detalle) {
                    http_response_code(404);
                    $mensaje = 'No encontramos ese radicado.';
                }
            } elseif ($pantalla === 'rutas') {
                $modeloRutas = new Ruta();
                $rutas = $modeloRutas->listar();
                $pendientes = $modeloRutas->pendientes();
                $encuestadores = $modeloRutas->encuestadores();
                $puntos = $modeloRutas->puntos();
            } elseif ($pantalla === 'entregas') {
                $rutas = (new Ruta())->delPunto((int) $usuario['punto']);
            } elseif ($pantalla === 'mis-rutas') {
                $rutas = (new Ruta())->delEncuestador((int) $usuario['id']);
            } elseif (in_array($pantalla, ['ruta', 'ruta-pdf'], true)) {
                $ruta = (new Ruta())->buscar($this->idSolicitado());
                if (!$ruta || !$this->puedeVerRuta($ruta, $usuario)) {
                    http_response_code(404);
                    $mensaje = 'No encontramos esa hoja de ruta o no tienes permiso para verla.';
                    $pantalla = $modulo;
                    $ruta = null;
                } elseif ($pantalla === 'ruta-pdf') {
                    $this->enviarPdfRuta($ruta);
                }
            } elseif ($pantalla === 'dashboard') {
                $dashboard = new Dashboard();
                $metricas = $dashboard->resumen();
                $puntos = $dashboard->porPunto();
                $rutas = array_slice((new Ruta())->listar(), 0, 6);
            } elseif ($pantalla === 'puntos') {
                $puntos = (new Dashboard())->porPunto();
            } elseif ($pantalla === 'informe') {
                $dashboard = new Dashboard();
                $this->enviarPdfAdministrativo($dashboard->resumen(), $dashboard->porPunto());
            }
        } catch (DomainException $error) {
            $mensaje = $error->getMessage();
            if ($pantalla === 'rutas') {
                $modeloRutas = new Ruta();
                $rutas = $modeloRutas->listar();
                $pendientes = $modeloRutas->pendientes();
                $encuestadores = $modeloRutas->encuestadores();
                $puntos = $modeloRutas->puntos();
            }
        } catch (PDOException $error) {
            http_response_code(503);
            error_log($error->getMessage());
            $mensaje = 'No fue posible completar la operación. Vuelve a intentarlo.';
        }

        // Los PDF no tienen vista HTML: si no se pudieron enviar, se vuelve al módulo del perfil.
        if (in_array($pantalla, ['ruta-pdf', 'informe'], true)) {
            $pantalla = $modulo;
        }

        $radicada = $_SESSION['radicada'] ?? null;
        unset($_SESSION['radicada']);
        require __DIR__ . '/../Views/layout.php';
    }

    private function validarCsrf(): void
    {
        $token = $_POST['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            http_response_code(403);
            exit('La sesión del formulario venció. Recarga la página.');
        }
    }

    private function motivoSinEncuesta(?array $contexto): string
    {
        return match (true) {
            !$contexto => 'No encontramos esa visita en tus hojas de ruta.',
            $contexto['ruta_estado'] !== 'entregada' => 'La hoja de ruta aún no ha sido entregada en el punto de atención.',
            $contexto['encuesta_id'] !== null => 'Esta visita ya tiene una encuesta registrada.',
            default => '',
        };
    }

    private function idSolicitado(): int
    {
        return filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
    }

    private function puedeVerRuta(array $ruta, array $usuario): bool
    {
        return match ($usuario['rol']) {
            'administrador', 'enrutador' => true,
            'ventanilla' => (int) $ruta['punto_entrega'] === (int) $usuario['punto'],
            'encuestador' => (int) $ruta['encuestador_id'] === (int) $usuario['id'],
            default => false,
        };
    }

    private function enviarPdfAdministrativo(array $metricas, array $puntos): never
    {
        $lineas = [
            'Fecha de generación: ' . date('d/m/Y H:i'),
            'Total de solicitudes: ' . $metricas['solicitudes'],
            'Solicitudes pendientes de asignación: ' . $metricas['pendientes'],
            'Solicitudes con más de 15 días sin asignar: ' . $metricas['vencidas'],
            'Hojas de ruta generadas: ' . $metricas['rutas'],
            'Hojas entregadas: ' . $metricas['entregadas'],
            'Encuestadores registrados: ' . $metricas['encuestadores'],
            'Solicitudes urbanas: ' . $metricas['urbanas'],
            'Solicitudes rurales: ' . $metricas['rurales'],
            '',
            'Encuestas diligenciadas: ' . $metricas['encuestas'],
            'Encuestas en revisión de calidad: ' . $metricas['en_revision'],
            'Resultados publicados: ' . ($metricas['aptas'] + $metricas['no_aptas'])
                . ' (aptos: ' . $metricas['aptas'] . ', no aptos: ' . $metricas['no_aptas'] . ')',
            'Resultados publicados dentro de 15 días: ' . $metricas['a_tiempo'],
            '',
            'Solicitudes por punto de atención:',
        ];
        foreach ($puntos as $punto) {
            $lineas[] = '- ' . $punto['nombre'] . ': ' . $punto['solicitudes'];
        }
        $this->salidaPdf('informe-administrativo.pdf', PdfSimple::crear('Encuestas Cali - Informe administrativo', $lineas));
    }

    private function enviarPdfRuta(array $ruta): never
    {
        $lineas = [
            'Hoja de ruta #' . $ruta['id'],
            'Fecha de trabajo: ' . $ruta['fecha_ruta'],
            'Encuestador: ' . $ruta['encuestador'],
            'Punto de entrega: ' . $ruta['punto_nombre'],
            'Estado: ' . ucfirst($ruta['estado']),
            'Total de encuestas: ' . count($ruta['solicitudes']),
            '',
            'Orden de visitas:',
        ];
        foreach ($ruta['solicitudes'] as $solicitud) {
            $sector = $solicitud['barrio'] ?: $solicitud['corregimiento'];
            $lineas[] = sprintf(
                '%02d. #%d - %s %s - %s - %s - Tel. %s',
                $solicitud['orden'],
                $solicitud['id'],
                $solicitud['nombres'],
                $solicitud['apellidos'],
                $solicitud['direccion'],
                $sector,
                $solicitud['celular']
            );
        }
        $this->salidaPdf('hoja-ruta-' . $ruta['id'] . '.pdf', PdfSimple::crear('Encuestas Cali - Hoja de ruta', $lineas));
    }

    private function salidaPdf(string $nombre, string $contenido): never
    {
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $nombre . '"');
        header('Content-Length: ' . strlen($contenido));
        echo $contenido;
        exit;
    }

    private function redirigir(string $url): never
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}
