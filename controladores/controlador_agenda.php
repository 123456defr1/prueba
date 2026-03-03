<?php
include_once(__DIR__ . '/../MODELO/modelo_agenda.php');

class controlador_agenda
{


    private $modelo_agenda;

    public function __construct()
    {
        $this->modelo_agenda = new modelo_agenda();
    }


    public function obtenerAgenda($idcampamento)
    {
        return $this->modelo_agenda->obtenerAgenda($idcampamento);
    }

    public function verificarConflictoHorario($idcampamento, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $idagenda_excluir = null)
    {
        return $this->modelo_agenda->verificarConflictoHorario($idcampamento, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $idagenda_excluir);
    }

    public function verificarUsuarioAsignado($idcampamento, $idusuario, $idagenda_excluir = null)
    {
        return $this->modelo_agenda->verificarUsuarioAsignado($idcampamento, $idusuario, $idagenda_excluir);
    }

    public function agregarActividad($idcampamento, $titulo, $descripcion, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $ubicacion = null, $responsable_idusuario = null)
    {
        return $this->modelo_agenda->agregarActividad($idcampamento, $titulo, $descripcion, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $ubicacion, $responsable_idusuario);
    }

    public function actualizarOrden($orden_items)
    {
        return $this->modelo_agenda->actualizarOrden($orden_items);
    }

    public function eliminarActividad($idagenda)
    {
        return $this->modelo_agenda->eliminarActividad($idagenda);
    }

    public function obtenerActividad($idagenda)
    {
        return $this->modelo_agenda->obtenerActividad($idagenda);
    }

    public function actualizarActividad($idagenda, $titulo, $descripcion, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $ubicacion = null, $responsable_idusuario = null)
    {
        return $this->modelo_agenda->actualizarActividad($idagenda, $titulo, $descripcion, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $ubicacion, $responsable_idusuario);
    }

    // Obtener agenda por campamento (alias)
    public function obtenerAgendaPorCampamento($idcampamento)
    {
        return $this->obtenerAgenda($idcampamento);
    }

    // Obtener programa del día
    public function obtenerProgramaDia($idactividad)
    {
        return $this->modelo_agenda->obtenerProgramaDia($idactividad);
    }

}


?>