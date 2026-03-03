<?php

class modelo_doctrina
{
    private $jsonPath;
    private $data;

    public function __construct()
    {
        $this->jsonPath = __DIR__ . '/../vistas/datos/lecciones_doctrina.json';
        $this->cargarDatos();
    }

    /**
     * Cargar datos desde el archivo JSON
     */
    private function cargarDatos()
    {
        if (file_exists($this->jsonPath)) {
            $jsonContent = file_get_contents($this->jsonPath);
            $decoded = json_decode($jsonContent, true);

            // Handle array wrapper if present
            if (is_array($decoded) && isset($decoded[0])) {
                $this->data = $decoded[0];
            } else {
                $this->data = $decoded;
            }
        } else {
            $this->data = ['categorias' => []];
        }
    }

    /**
     * Obtener todas las categorías con sus lecciones
     */
    public function obtenerCategorias()
    {
        return $this->data['categorias'] ?? [];
    }

    /**
     * Obtener lecciones de una categoría específica
     */
    public function obtenerLeccionesPorCategoria($categoriaId)
    {
        $categorias = $this->obtenerCategorias();
        foreach ($categorias as $categoria) {
            if ($categoria['id'] === $categoriaId) {
                return $categoria['lecciones'] ?? [];
            }
        }
        return [];
    }

    /**
     * Obtener todas las lecciones (método legacy para compatibilidad)
     */
    public function obtenerLecciones()
    {
        $todasLecciones = [];
        $categorias = $this->obtenerCategorias();

        foreach ($categorias as $categoria) {
            if (isset($categoria['lecciones'])) {
                foreach ($categoria['lecciones'] as $leccion) {
                    $leccion['categoria'] = $categoria['nombre'];
                    $leccion['categoria_id'] = $categoria['id'];
                    $leccion['icono'] = $categoria['icono'];
                    $todasLecciones[] = $leccion;
                }
            }
        }

        return $todasLecciones;
    }

    /**
     * Obtener una lección específica por número y categoría
     */
    public function obtenerLeccion($numero, $categoriaId = null)
    {
        if ($categoriaId) {
            $lecciones = $this->obtenerLeccionesPorCategoria($categoriaId);
            foreach ($lecciones as $leccion) {
                if ($leccion['numero'] == $numero) {
                    return $leccion;
                }
            }
        } else {
            // Buscar en todas las lecciones
            $lecciones = $this->obtenerLecciones();
            foreach ($lecciones as $leccion) {
                if ($leccion['numero'] == $numero) {
                    return $leccion;
                }
            }
        }
        return null;
    }

    /**
     * Verificar si un archivo de lección existe
     */
    public function leccionExiste($archivo)
    {
        $ruta = __DIR__ . "/../vistas/Doctrina/" . $archivo;
        return file_exists($ruta);
    }

    /**
     * Verificar disponibilidad de lección (método helper)
     */
    public function verificarDisponibilidad($leccion)
    {
        if (is_array($leccion)) {
            return isset($leccion['disponible']) && $leccion['disponible'] === true;
        }
        return false;
    }
    /**
     * Obtener contenido completo de una lección
     */
    public function obtenerContenidoLeccion($categoriaId, $numero)
    {
        $lecciones = $this->obtenerLeccionesPorCategoria($categoriaId);
        foreach ($lecciones as $leccion) {
            if ($leccion['numero'] == $numero) {
                return $leccion;
            }
        }
        return null;
    }
}
?>