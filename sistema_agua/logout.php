<?php
/**
 * logout.php - Cierre de sesión.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */
require_once 'auth.php';
// Cerrar sesión solo por POST con token, para que nadie pueda sacarte con un enlace.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $_SESSION = [];
    session_destroy();
}
header('Location: index.php');
exit;
