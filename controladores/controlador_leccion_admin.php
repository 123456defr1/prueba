<?php

class ControladorLeccionAdmin
{
    private $archivoJSON;

    public function __construct()
    {
        $this->archivoJSON = __DIR__ . '/../vistas/datos/lecciones_doctrina.json';
    }

    /**
     * Cargar datos del JSON
     */
    private function cargarDatos()
    {
        if (!file_exists($this->archivoJSON)) {
            return ['categorias' => []];
        }

        $contenido = file_get_contents($this->archivoJSON);
        return json_decode($contenido, true);
    }

    /**
     * Guardar datos al JSON
     */
    private function guardarDatos($datos)
    {
        // Crear backup antes de guardar
        if (file_exists($this->archivoJSON)) {
            $backup = $this->archivoJSON . '.backup.' . date('YmdHis');
            copy($this->archivoJSON, $backup);
        }

        $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents($this->archivoJSON, $json) !== false;
    }

    /**
     * Listar todas las lecciones por categoría
     */
    public function listarLecciones()
    {
        $datos = $this->cargarDatos();
        return $datos['categorias'] ?? [];
    }

    /**
     * Obtener una lección específica
     */
    public function obtenerLeccion($categoriaId, $numero)
    {
        $datos = $this->cargarDatos();

        foreach ($datos['categorias'] as $categoria) {
            if ($categoria['id'] === $categoriaId) {
                foreach ($categoria['lecciones'] as $leccion) {
                    if ($leccion['numero'] == $numero) {
                        return [
                            'categoria' => $categoria,
                            'leccion' => $leccion
                        ];
                    }
                }
            }
        }

        return null;
    }

    /**
     * Guardar o actualizar lección
     */
    public function guardarLeccion($categoriaId, $leccionData)
    {
        $datos = $this->cargarDatos();
        $encontrado = false;

        foreach ($datos['categorias'] as &$categoria) {
            if ($categoria['id'] === $categoriaId) {
                // Buscar si la lección ya existe
                foreach ($categoria['lecciones'] as &$leccion) {
                    if ($leccion['numero'] == $leccionData['numero']) {
                        // Actualizar lección existente
                        $leccion = array_merge($leccion, $leccionData);
                        $encontrado = true;
                        break;
                    }
                }

                // Si no existe, agregar nueva
                if (!$encontrado) {
                    $categoria['lecciones'][] = $leccionData;
                    // Ordenar por número
                    usort($categoria['lecciones'], function ($a, $b) {
                        return $a['numero'] - $b['numero'];
                    });
                }
                break;
            }
        }

        return $this->guardarDatos($datos);
    }

    /**
     * Eliminar lección
     */
    public function eliminarLeccion($categoriaId, $numero)
    {
        $datos = $this->cargarDatos();

        foreach ($datos['categorias'] as &$categoria) {
            if ($categoria['id'] === $categoriaId) {
                foreach ($categoria['lecciones'] as $index => $leccion) {
                    if ($leccion['numero'] == $numero) {
                        array_splice($categoria['lecciones'], $index, 1);
                        return $this->guardarDatos($datos);
                    }
                }
            }
        }

        return false;
    }

    /**
     * Validar estructura de lección
     */
    public function validarLeccion($data)
    {
        $errores = [];

        if (empty($data['numero']) || !is_numeric($data['numero'])) {
            $errores[] = "El número de lección es requerido y debe ser numérico";
        }

        if (empty($data['titulo'])) {
            $errores[] = "El título es requerido";
        }

        if (empty($data['descripcion'])) {
            $errores[] = "La descripción es requerida";
        }

        if (!isset($data['disponible'])) {
            $errores[] = "El estado de disponibilidad es requerido";
        }

        return $errores;
    }

    /**
     * Obtener categorías disponibles
     */
    public function obtenerCategorias()
    {
        $datos = $this->cargarDatos();
        return array_map(function ($cat) {
            return [
                'id' => $cat['id'],
                'nombre' => $cat['nombre']
            ];
        }, $datos['categorias'] ?? []);
    }
}

?>