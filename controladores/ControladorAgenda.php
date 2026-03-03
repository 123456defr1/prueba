<?php

require_once(__DIR__ . '/../MODELO/modelo_agenda.php');
require_once(__DIR__ . '/../MODELO/modelo_campamento.php');
require_once(__DIR__ . '/../config/database.php');

/**
 * Controlador para gestión de agenda de campamentos
 * Sigue patrón MVC - maneja lógica de negocio y validaciones
 */
class ControladorAgenda
{
    private $modeloAgenda;
    private $modeloCampamento;

    public function __construct()
    {
        $this->modeloAgenda = new modelo_agenda();
        $this->modeloCampamento = new modelo_campamento();
    }

    /**
     * Obtener agenda de campamento con validación de departamento
     * @param int $idCampamento ID del campamento
     * @param int $distrito_id ID del distrito del usuario
     * @return array Resultado con agenda y datos del campamento
     */
    public function obtenerAgendaCampamento($idCampamento, $distrito_id)
    {
        try {
            $pdo = getConnection();

            // Obtener departamento del distrito
            $stmtDept = $pdo->prepare("SELECT iddepartamento FROM distrito WHERE iddistrito = :iddistrito");
            $stmtDept->execute([':iddistrito' => $distrito_id]);
            $deptoData = $stmtDept->fetch(PDO::FETCH_ASSOC);
            $iddepartamento = $deptoData['iddepartamento'] ?? null;

            if (!$iddepartamento) {
                return [
                    'success' => false,
                    'message' => 'No se pudo determinar el departamento'
                ];
            }

            // Verificar que el campamento pertenece al distrito Y departamento del usuario
            $campamento = $this->modeloCampamento->obtenercampamento($idCampamento);

            if (!$campamento) {
                return [
                    'success' => false,
                    'message' => 'Campamento no encontrado'
                ];
            }

            // Verificar que la actividad pertenece al departamento correcto
            $stmtVerificar = $pdo->prepare("
                SELECT idactividad 
                FROM actividad 
                WHERE idactividad = :idCampamento 
                AND iddepartamento = :iddepartamento
            ");
            $stmtVerificar->execute([
                ':idCampamento' => $idCampamento,
                ':iddepartamento' => $iddepartamento
            ]);

            if ($stmtVerificar->rowCount() === 0) {
                return [
                    'success' => false,
                    'message' => 'No tienes acceso a este campamento. Solo puedes ver campamentos de tu departamento.'
                ];
            }

            // Obtener agenda
            $agenda = $this->modeloAgenda->obtenerAgenda($idCampamento);

            // Agrupar por fecha
            $agendaPorDia = [];
            foreach ($agenda as $actividad) {
                $fecha = date('Y-m-d', strtotime($actividad['fecha_hora']));
                if (!isset($agendaPorDia[$fecha])) {
                    $agendaPorDia[$fecha] = [];
                }
                $agendaPorDia[$fecha][] = $actividad;
            }

            return [
                'success' => true,
                'campamento' => $campamento,
                'agenda' => $agenda,
                'agendaPorDia' => $agendaPorDia
            ];

        } catch (Exception $e) {
            error_log("Error en obtenerAgendaCampamento: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener la agenda: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Obtener agenda por campamento (método simplificado)
     * @param int $idCampamento ID del campamento
     * @return array Lista de actividades de la agenda
     */
    public function obtenerAgendaPorCampamento($idCampamento)
    {
        return $this->modeloAgenda->obtenerAgenda($idCampamento);
    }

    /**
     * Crear nueva actividad en la agenda
     * @param array $datos Datos de la actividad
     * @return mixed ID de la actividad creada o false en caso de error
     */
    public function crearActividad($datos)
    {
        try {
            // Validar datos requeridos
            if (empty($datos['idcampamento']) || empty($datos['titulo']) || empty($datos['fecha_hora'])) {
                return false;
            }

            // Separar fecha y hora
            $fecha_hora_completa = $datos['fecha_hora'];
            $fecha = date('Y-m-d', strtotime($fecha_hora_completa));
            $hora_inicio = date('H:i:s', strtotime($fecha_hora_completa));

            // Hora fin puede ser null o calculada (1 hora después)
            $hora_fin = null;

            // Tipo de actividad por defecto
            $tipo_actividad = $datos['tipo_actividad'] ?? 'general';

            return $this->modeloAgenda->agregarActividad(
                $datos['idcampamento'],
                $datos['titulo'],
                $datos['descripcion'] ?? '',
                $fecha,
                $hora_inicio,
                $hora_fin,
                $tipo_actividad,
                $datos['ubicacion'] ?? null,
                $datos['responsable_idpersona'] ?? null
            );
        } catch (Exception $e) {
            error_log("Error en crearActividad: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Alias para crearActividad (para compatibilidad)
     */
    public function crear($datos)
    {
        return $this->crearActividad($datos);
    }
}
?>