<?php
/**
 * cambiar_estado.php - Cambia el estado de un reporte entre 'pendiente' y 'atendido'.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */

require_once 'connection.php';
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método de solicitud no válido.");
}

requiere_admin();
csrf_verificar();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$nuevo_estado = trim($_POST['nuevo_estado'] ?? '');

if ($id === false || $id === null) {
    die("ID de registro no válido.");
}

if (!in_array($nuevo_estado, ['pendiente', 'atendido'], true)) {
    die("Estado no válido.");
}

try {
    $sql = "UPDATE reportes_agua SET estado = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nuevo_estado, $id]);

    header("Location: tabla.php?msg=estado_actualizado");
    exit;

} catch (PDOException $e) {
    die("Error al actualizar el estado: " . htmlspecialchars($e->getMessage()));
}
