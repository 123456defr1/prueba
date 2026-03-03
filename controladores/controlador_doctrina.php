<?php
include_once(__DIR__ . "/../MODELO/modelo_doctrina.php");

class controlador_doctrina
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new modelo_doctrina();
    }

    /**
     * Obtener todas las categorías con sus lecciones
     */
    public function obtenerCategorias()
    {
        return $this->modelo->obtenerCategorias();
    }

    /**
     * Obtener todas las lecciones
     */
    public function obtenerTodasLasLecciones()
    {
        return $this->modelo->obtenerLecciones();
    }

    /**
     * Obtener lección por número
     */
    public function obtenerLeccionPorNumero($numero)
    {
        return $this->modelo->obtenerLeccion($numero);
    }

    /**
     * Verificar disponibilidad de lección
     */
    public function verificarDisponibilidad($archivo)
    {
        return $this->modelo->leccionExiste($archivo);
    }
    /**
     * Obtener contenido completo de lección
     */
    public function obtenerContenidoLeccion($categoriaId, $numero)
    {
        return $this->modelo->obtenerContenidoLeccion($categoriaId, $numero);
    }
}
?>