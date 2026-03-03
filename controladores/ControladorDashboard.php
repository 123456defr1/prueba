<?php

require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../MODELO/modelo_campamento.php');
require_once(__DIR__ . '/../MODELO/modelo_inscripcion.php');

/**
 * Controlador para el Dashboard Distrital
 * Maneja todas las estadísticas y datos del panel de control
 * Sigue patrón MVC - sin lógica de negocio en las vistas
 */
class ControladorDashboard
{
    private $modeloCampamento;
    private $modeloInscripcion;

    public function __construct()
    {
        $this->modeloCampamento = new modelo_campamento();
        $this->modeloInscripcion = new modelo_inscripcion();
    }

    /**
     * Obtener todas las estadísticas del distrito filtradas por departamento
     * @param int $distrito_id ID del distrito del us uario
     * @return array Estadísticas completas del dashboard
     */
    public function obtenerEstadisticasDistrito($distrito_id)
    {
        try {
            $pdo = getConnection();

            // 1. IMPORTANTE: Obtener departamento del USUARIO, no del distrito
            $stmtDept = $pdo->prepare("SELECT iddepartamento FROM usuario WHERE distrito_id = :distrito_id LIMIT 1");
            $stmtDept->execute([':distrito_id' => $distrito_id]);
            $deptoData = $stmtDept->fetch(PDO::FETCH_ASSOC);
            $iddepartamento = $deptoData['iddepartamento'] ?? null;

            if (!$iddepartamento) {
                return [
                    'success' => false,
                    'message' => 'No se pudo determinar el departamento del usuario'
                ];
            }

            // 2. Obtener SOLO campamentos del departamento del usuario
            $stmt = $pdo->prepare("
                SELECT DISTINCT a.*
                FROM actividad a
                WHERE a.iddepartamento = :iddepartamento
                AND a.tipo IN ('campamento', 'convencion')
                ORDER BY a.fecha_inicio DESC
            ");
            $stmt->execute([
                ':iddepartamento' => $iddepartamento
            ]);
            $campamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 3. Contar inscripciones pendientes de validación
            $inscripciones_pendientes = 0;
            foreach ($campamentos as $camp) {
                $inscritos = $this->modeloInscripcion->listarInscripcionesPorActividad($camp['idactividad']);
                foreach ($inscritos as $insc) {
                    if ($insc['estado_pago'] == 'pendiente') {
                        $inscripciones_pendientes++;
                    }
                }
            }

            // 4. Obtener pagos pendientes de validación (efectivo físico)
            $sql = "SELECT COUNT(*) as total
                    FROM inscripcion i
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    WHERE a.iddepartamento = :iddepartamento
                    AND i.metodo_pago = 'efectivo_fisico'
                    AND i.estado_pago = 'pendiente'";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':iddepartamento' => $iddepartamento
            ]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $pagos_pendientes = $resultado['total'] ?? 0;

            return [
                'success' => true,
                'campamentos' => $campamentos,
                'total_campamentos' => count($campamentos),
                'inscripciones_pendientes' => $inscripciones_pendientes,
                'pagos_pendientes' => $pagos_pendientes,
                'iddepartamento' => $iddepartamento
            ];

        } catch (Exception $e) {
            error_log("Error en obtenerEstadisticasDistrito: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener estadísticas',
                'campamentos' => [],
                'total_campamentos' => 0,
                'inscripciones_pendientes' => 0,
                'pagos_pendientes' => 0
            ];
        }
    }
}
?>