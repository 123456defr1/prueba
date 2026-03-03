<?php
include_once(__DIR__ . "/../MODELO/modelo_dashboard.php");

class ControladorDashboard {
    private $modelo;

    public function __construct() {
        $this->modelo = new ModeloDashboard();
    }

    public function getEstadisticasGenerales() {
        return [
            'total_actividades' => $this->modelo->getTotalActividades(),
            'total_chats' => $this->modelo->getTotalChats(),
            'total_pagos_aprobados' => $this->modelo->getTotalPagosAprobados(),
            'total_usuarios_chats' => $this->modelo->getTotalUsuariosEnChats()
        ];
    }

    public function getChatsPorDistrito() {
        return $this->modelo->getChatsPorDistrito();
    }

    public function getPagosRecientes() {
        return $this->modelo->getPagosRecientes();
    }

    public function getActividadPorDistrito() {
        return $this->modelo->getActividadPorDistrito();
    }

    public function getUsuariosMasActivos() {
        return $this->modelo->getUsuariosMasActivos();
    }
}
?>
