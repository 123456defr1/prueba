<?php
require_once(__DIR__ . "/../MODELO/ModeloDepartamento.php");
require_once(__DIR__ . "/../MODELO/modelo_escuela_sabatica.php");
require_once(__DIR__ . "/../MODELO/modelo_Evento.php");
require_once(__DIR__ . "/../MODELO/modelo_actividad.php");
require_once(__DIR__ . "/../MODELO/modelo_galeria_multimedia.php");


class ControladorDepartamento
{
    private $modeloDepartamento;
    private $modeloEscuela;
    private $modeloEvento;
    private $modeloActividad;
    private $modeloGaleria;
    private $modeloDepartamentoDB; // New DB model

    public function __construct()
    {
        $this->modeloDepartamento = new ModeloDepartamento();
        $this->modeloEscuela = new modelo_Escuelasabatica();
        $this->modeloEvento = new modelo_Evento();
        $this->modeloActividad = new modelo_actividad();
        $this->modeloGaleria = new modelo_galeria_multimedia();
        
        // Include and instantiate DB model for departments
        require_once(__DIR__ . "/../MODELO/modelo_departamento.php");
        $this->modeloDepartamentoDB = new modelo_departamento();
    }

    /**
     * Obtener toda la información de un departamento
     * @param string $tipo - 'juvenil', 'femenil', 'infantil'
     * @return array|null
     */
    public function obtenerDatosDepartamento($tipo)
    {
        // Validar tipo de departamento
        if (!$this->modeloDepartamento->esValido($tipo)) {
            return null;
        }

        // Obtener información del departamento
        $departamento = $this->modeloDepartamento->obtenerDepartamento($tipo);
        if (!$departamento) {
            return null;
        }

        // Obtener escuelas sabáticas del departamento
        $escuelas = $this->obtenerEscuelasDepartamento($tipo);

        // Obtener actividades REALES de BD (eventos + actividades)
        $actividades = $this->obtenerActividadesReales($tipo);

        // Obtener estadísticas
        $estadisticas = $this->modeloDepartamento->obtenerEstadisticas($tipo);

        // Obtener fotos de actividades del departamento usando ID dinámico
        $iddepto = null;
        $deptosDB = $this->modeloDepartamentoDB->listarDepartamentos();
        foreach ($deptosDB as $d) {
            if (stripos($d['nombre'], $tipo) !== false) {
                $iddepto = $d['iddepartamento'];
                break;
            }
        }
        
        // Fallback hardcoded
        if (!$iddepto) {
            $departamentoIds = ['juvenil' => 1, 'infantil' => 2, 'femenil' => 3];
            $iddepto = isset($departamentoIds[$tipo]) ? $departamentoIds[$tipo] : null;
        }

        $fotos = $iddepto ? $this->modeloGaleria->obtenerFotosPorDepartamento($iddepto, 8) : [];

        return [
            'departamento' => $departamento,
            'escuelas' => $escuelas,
            'actividades' => $actividades,
            'estadisticas' => $estadisticas,
            'total_escuelas' => count($escuelas),
            'fotos' => $fotos
        ];
    }

    /**
     * Obtener actividades reales de la base de datos 
     * Combina eventos y actividades (campamentos/convenciones)
     * @param string $tipo - tipo de departamento
     * @return array
     */
    private function obtenerActividadesReales($tipo)
    {
        // Obtener ID real de la BD buscando por nombre con múltiples palabras clave
        $iddepto = null;
        $deptosDB = $this->modeloDepartamentoDB->listarDepartamentos();
        
        $keywords = [
            'juvenil' => ['juvenil', 'joven', 'adolescente'],
            'femenil' => ['femenil', 'dama', 'mujer', 'femenina'],
            'infantil' => ['infantil', 'niñ', 'infante', 'menor']
        ];

        $busqueda = isset($keywords[$tipo]) ? $keywords[$tipo] : [$tipo];

        foreach ($deptosDB as $d) {
            foreach ($busqueda as $term) {
                if (stripos($d['nombre'], $term) !== false) {
                    $iddepto = $d['iddepartamento'];
                    break 2; // Salir de ambos loops
                }
            }
        }

        // Fallback a mapa hardcoded si falla la búsqueda dinámica
        if (!$iddepto) {
            $departamentoIds = [
                'juvenil' => 1,
                'infantil' => 2,
                'femenil' => 3
            ];
            $iddepto = isset($departamentoIds[$tipo]) ? $departamentoIds[$tipo] : null;
        }

        if (!$iddepto) {
            // Último intento: Buscar ID 1, 2, 3 si existen en DB y asumir mapeo estándar
            // Esto ayuda si los nombres son totalmente diferentes pero mantuvieron IDs
            foreach ($deptosDB as $d) {
                if ($tipo == 'juvenil' && $d['iddepartamento'] == 1) $iddepto = 1;
                if ($tipo == 'infantil' && $d['iddepartamento'] == 2) $iddepto = 2;
                if ($tipo == 'femenil' && $d['iddepartamento'] == 3) $iddepto = 3;
            }
        }

        if (!$iddepto) {
            return [];
        }

        $resultado = [];

        // 1. Obtener eventos del departamento
        $eventos = $this->modeloEvento->listarEventosPorDepartamento($iddepto);
        $hoy = date('Y-m-d');

        foreach ($eventos as $evento) {
            // Filtrar eventos pasados
            if ($evento['fecha'] < $hoy) {
                continue;
            }

            $resultado[] = [
                'titulo' => $evento['titulo'],
                'descripcion' => $evento['descripcion'] ?? '',
                'icono' => 'bi-calendar-event',
                'edad' => 'Todas las edades',
                'horario' => date('d/m/Y', strtotime($evento['fecha'])) . ' a las ' . date('H:i', strtotime($evento['hora'])),
                'fecha_iso' => $evento['fecha'],
                'hora_iso' => $evento['hora'],
                'tipo' => 'evento',
                'lugar' => $evento['lugar'] ?? 'Por definir',
                'foto_url' => !empty($evento['foto']) ? 'vistas/admin/' . $evento['foto'] : null
            ];
        }

        // 2. Obtener actividades (campamentos, convenciones, reuniones) del departamento
        $actividades = $this->modeloActividad->listarActividades(['iddepartamento' => $iddepto]);
        foreach ($actividades as $actividad) {
            
            // Determinar fecha de referencia para filtrar (usar fecha_fin si existe, sino fecha_inicio)
            $fecha_referencia = !empty($actividad['fecha_fin']) ? $actividad['fecha_fin'] : $actividad['fecha_inicio'];
            
            // Filtrar actividades pasadas
            if ($fecha_referencia < $hoy) {
                continue;
            }

            // Determinar horario: usar campo texto si existe, sino fechas
            $horario = !empty($actividad['horario']) 
                ? $actividad['horario'] 
                : date('d/m/Y', strtotime($actividad['fecha_inicio'])) . ' - ' . date('d/m/Y', strtotime($actividad['fecha_fin']));

            // Determinar icono
            $icono = 'bi-people'; // Default
            if (isset($actividad['tipo'])) {
                 if ($actividad['tipo'] === 'campamento') $icono = 'bi-tree';
                 elseif ($actividad['tipo'] === 'estudio') $icono = 'bi-book';
                 elseif ($actividad['tipo'] === 'reunion') $icono = 'bi-peace';
                 elseif ($actividad['tipo'] === 'taller') $icono = 'bi-person-raised-hand';
                 elseif ($actividad['tipo'] === 'servicio') $icono = 'bi-bag-heart';
            }

            $resultado[] = [
                'titulo' => $actividad['nombre'],
                'descripcion' => $actividad['descripcion'],
                'icono' => $icono,
                'edad' => 'Todas las edades', // Podríamos agregar columna edad a BD futuramente
                'horario' => $horario,
                'fecha_iso' => $actividad['fecha_inicio'] ?? null,
                'hora_iso' => $actividad['hora_inicio'] ?? null, // Assuming table has hora_inicio, checking modello_actividad might be needed but safe to add null coalescing
                'tipo' => 'actividad',
                'lugar' => $actividad['lugar'] ?? 'Por confirmar',
                'foto_url' => null
            ];
        }

        // Si no hay datos reales, retornar arreglo vacío para no mostrar placeholders
        if (empty($resultado)) {
            return [];
        }

        return $resultado;
    }

    /**
     * Obtener escuelas sabáticas filtradas por tipo de departamento
     * @param string $tipo
     * @return array
     */
    private function obtenerEscuelasDepartamento($tipo)
    {
        $todasEscuelas = $this->modeloEscuela->listarEscuelaSabatica();

        // Filtrar por tipo
        $escuelasFiltradas = array_filter($todasEscuelas, function ($escuela) use ($tipo) {
            return strtolower($escuela['tipo']) === strtolower($tipo);
        });

        // Ordenar por año y trimestre descendente
        usort($escuelasFiltradas, function ($a, $b) {
            $anioA = intval($a['anio']);
            $anioB = intval($b['anio']);

            if ($anioA != $anioB) {
                return $anioB - $anioA;
            }

            // Convertir trimestre texto a número para comparar
            $trimestreMap = ['primer' => 1, 'segundo' => 2, 'tercer' => 3, 'cuarto' => 4];
            $trimA = isset($trimestreMap[strtolower($a['trimestre'])]) ? $trimestreMap[strtolower($a['trimestre'])] : intval($a['trimestre']);
            $trimB = isset($trimestreMap[strtolower($b['trimestre'])]) ? $trimestreMap[strtolower($b['trimestre'])] : intval($b['trimestre']);

            return $trimB - $trimA;
        });

        return $escuelasFiltradas;
    }

    /**
     * Listar todos los departamentos con información básica
     * @return array
     */
    public function listarTodosDepartamentos()
    {
        $departamentos = $this->modeloDepartamento->listarDepartamentos();
        $resultado = [];

        foreach ($departamentos as $dept) {
            if ($dept) {
                $tipo = $dept['tipo'];
                $escuelas = $this->obtenerEscuelasDepartamento($tipo);

                $resultado[] = [
                    'tipo' => $tipo,
                    'nombre' => $dept['nombre'],
                    'nombre_corto' => $dept['nombre_corto'],
                    'descripcion' => $dept['descripcion'],
                    'icono' => $dept['icono'],
                    'emoji' => $dept['emoji'],
                    'total_escuelas' => count($escuelas),
                    'color_primario' => $dept['color_primario']
                ];
            }
        }

        return $resultado;
    }

    /**
     * Obtener la escuela más reciente de un departamento
     * @param string $tipo
     * @return array|null
     */
    public function obtenerEscuelaReciente($tipo)
    {
        $escuelas = $this->obtenerEscuelasDepartamento($tipo);
        return !empty($escuelas) ? $escuelas[0] : null;
    }

    /**
     * Validar acceso a un departamento
     * @param string $tipo
     * @return bool
     */
    public function validarAcceso($tipo)
    {
        return $this->modeloDepartamento->esValido($tipo);
    }
}
?>