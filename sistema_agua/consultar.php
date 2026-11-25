<?php
/**
 * consultar.php - READ: consulta todos los registros de reportes_agua
 *
 * Proyecto: Sistema Web PAEC - Agua (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 * Propósito: Dejar listo $stmt con los registros; tabla.php lo recorre
 *            con while para dibujar las filas de la tabla HTML.
 */

require_once 'connection.php';

try {
    // Más recientes primero: el comité ve de inmediato los reportes nuevos.
    // Se listan las columnas en lugar de usar * para que el código documente
    // qué datos necesita la tabla.
    $sql = "SELECT id, nombre, tipo_accion, ubicacion, detalle, fecha
            FROM reportes_agua
            ORDER BY fecha DESC, id DESC";
    $stmt = $pdo->query($sql);
} catch (PDOException $e) {
    die("Error al consultar los registros: " . htmlspecialchars($e->getMessage()));
}
