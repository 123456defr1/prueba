<?php
include_once(__DIR__ . '/../MODELO/modelo_Evento.php');

class controlador_Evento
{
    private $modelo_Evento;
    public function __construct()
    {
        $this->modelo_Evento = new modelo_Evento();
    }
    public function listarEventos()
    {
        return $this->modelo_Evento->listarEventos();
    }
    public function listarEventosRecientes($limite = 3)
    {
        return $this->modelo_Evento->listarEventosRecientes($limite);
    }
    public function listarEventosPorDepartamento($iddepartamento)
    {
        return $this->modelo_Evento->listarEventosPorDepartamento($iddepartamento);
    }
    public function getEventoPorId($idevento)
    {
        return $this->modelo_Evento->getEventoPorId($idevento);
    }
    public function nuevoEvento($tipo, $titulo, $foto, $lugar, $fecha, $hora, $iddistrito, $iddepartamento, $creadopor)
    {
        try {
            $modelo = new modelo_Evento(); // Corregido el nombre de la clase
            $existe = $modelo->existeEventoMismoDiaHora($fecha, $hora);

            if ($existe) {
                return [
                    'success' => false,
                    'message' => '<div class="alert alert-warning d-flex align-items-center" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div>⚠️ Este evento ya fue creado para esta fecha y hora</div>
                                 </div>'
                ];
            }

            // Validar que el distrito exista (Si NO es nacional/0)
            if ($iddistrito != 0) {
                $modeloDistrito = new modelo_distrito();
                $distrito = $modeloDistrito->obtenerPorId($iddistrito);

                if (!$distrito) {
                    return [
                        'success' => false,
                        'message' => '<div class="alert alert-danger d-flex align-items-center" role="alert">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <div>⚠️ El distrito seleccionado no es válido</div>
                                     </div>'
                    ];
                }
                // Validación de pertenencia al departamento removida - distrito y departamento son campos independientes
            }

            // Crear el evento
            $idEvento = $modelo->nuevoEvento($tipo, $titulo, $foto, $lugar, $fecha, $hora, $iddistrito, $iddepartamento, $creadopor);

            if ($idEvento) {
                return [
                    'success' => true,
                    'message' => '<div class="alert alert-success d-flex align-items-center" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <div>✅ Evento guardado correctamente</div>
                                 </div>',
                    'id' => $idEvento
                ];
            } else {
                throw new Exception("No se pudo crear el evento");
            }

        } catch (Exception $e) {
            error_log("Error al crear evento: " . $e->getMessage());
            return [
                'success' => false,
                'message' => '<div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <div>⚠️ Error al guardar el evento: ' . htmlspecialchars($e->getMessage()) . '</div>
                             </div>'
            ];
        }
    }
    public function editarEvento($idevento, $tipo, $titulo, $foto, $lugar, $fecha, $hora, $iddistrito, $iddepartamento, $creadopor)
    {
        return $this->modelo_Evento->editarEvento($idevento, $tipo, $titulo, $foto, $lugar, $fecha, $hora, $iddistrito, $iddepartamento, $creadopor);
    }
    public function eliminarEvento($idevento)
    {
        return $this->modelo_Evento->eliminarEvento($idevento);
    }

    // ================= MÉTODOS DE GALERÍA =================

    public function obtenerFotosEvento($idevento)
    {
        return $this->modelo_Evento->obtenerFotosEvento($idevento);
    }

    public function agregarFotosGaleria($idevento, $fotos)
    {
        return $this->modelo_Evento->agregarFotosGaleria($idevento, $fotos);
    }

    public function eliminarEventosPasados()
    {
        return $this->modelo_Evento->eliminarEventosPasados();
    }
}
?>