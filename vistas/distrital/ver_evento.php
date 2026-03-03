<?php
// Redirigir ver_evento.php a ver_campamento.php
// Ambos son lo mismo: eventos/campamentos son actividades

if (isset($_GET['id'])) {
    header("Location: ver_campamento.php?id=" . $_GET['id']);
} else {
    header("Location: campamentos_distrito.php");
}
exit();
