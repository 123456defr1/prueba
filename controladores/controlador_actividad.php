<?php
include_once(__DIR__ . "/../MODELO/modelo_actividad.php");

class controlador_actividad
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new modelo_actividad();
    }

    public function crearActividad(
        $nombre,
        $tipo,
        $descripcion,
        $fecha_inicio,
        $fecha_fin,
        $fecha_limite_inscripcion,
        $lugar = null,
        $costo,
        $iddepartamento = null,
        $iddistrito = null,
        $estado = 'activo'
    ) {
        $idactividad = $this->modelo->nuevaActividad(
            $nombre,
            $tipo,
            $descripcion,
            $fecha_inicio,
            $fecha_fin,
            $fecha_limite_inscripcion,
            $lugar,
            $costo,
            $iddepartamento,
            $iddistrito,
            $estado
        );

        return $idactividad; // Retornar ID directamente para compatibilidad
    }

    // Alias para compatibilidad con vistas existentes
    public function crearCampamento(
        $nombre,
        $tipo,
        $descripcion,
        $fecha_inicio,
        $fecha_fin,
        $fecha_limite_inscripcion,
        $lugar,
        $costo,
        $iddepartamento,
        $iddistrito,
        $estado,
        $creadopor = null // Ignorar este parámetro por ahora
    ) {
        return $this->crearActividad(
            $nombre,
            $tipo,
            $descripcion,
            $fecha_inicio,
            $fecha_fin,
            $fecha_limite_inscripcion,
            $lugar,
            $costo,
            $iddepartamento,
            $iddistrito,
            $estado
        );
    }

    public function actualizarActividad(
        $id,
        $nombre,
        $tipo,
        $descripcion,
        $fecha_inicio,
        $fecha_fin,
        $fecha_limite_inscripcion,
        $lugar = null,
        $costo,
        $iddepartamento = null,
        $iddistrito = null,
        $estado
    ) {
        return $this->modelo->actualizarActividad(
            $id,
            $nombre,
            $tipo,
            $descripcion,
            $fecha_inicio,
            $fecha_fin,
            $fecha_limite_inscripcion,
            $lugar,
            $costo,
            $iddepartamento,
            $iddistrito,
            $estado
        );
    }

    // Alias para compatibilidad
    public function actualizarCampamento(
        $id,
        $nombre,
        $tipo,
        $descripcion,
        $fecha_inicio,
        $fecha_fin,
        $fecha_limite_inscripcion,
        $lugar,
        $costo,
        $iddepartamento,
        $iddistrito,
        $estado,
        $actualizadopor = null // Ignorar
    ) {
        return $this->actualizarActividad(
            $id,
            $nombre,
            $tipo,
            $descripcion,
            $fecha_inicio,
            $fecha_fin,
            $fecha_limite_inscripcion,
            $lugar,
            $costo,
            $iddepartamento,
            $iddistrito,
            $estado
        );
    }

    public function eliminarActividad($id)
    {
        return $this->modelo->eliminarActividad($id);
    }

    // Alias para compatibilidad
    public function eliminarCampamento($id, $usuario = null)
    {
        return $this->eliminarActividad($id);
    }

    public function obtenerActividad($id)
    {
        return $this->modelo->obtenerActividad($id);
    }

    // Alias para compatibilidad
    public function obtenerCampamento($id)
    {
        return $this->obtenerActividad($id);
    }

    public function listarActividades($filtros = [])
    {
        return $this->modelo->listarActividades($filtros);
    }

    // Alias para compatibilidad
    public function listarCampamentos($filtros = [])
    {
        return $this->modelo->listarActividades($filtros);
    }

    public function listarActividadesActivas()
    {
        return $this->modelo->listarActividadesActivas();
    }

    public function listarCampamentosActivos()
    {
        return $this->modelo->listarCampamentos();
    }

    public function listarActividadesPorDepartamento($iddepartamento)
    {
        return $this->modelo->listarActividades(['iddepartamento' => $iddepartamento, 'estado' => 'activo']);
    }

    public function listarConvenciones()
    {
        return $this->modelo->listarConvenciones();
    }

    public function eliminarActividadesPasadas()
    {
        return $this->modelo->eliminarActividadesPasadas();
    }
}
?>