<?php
/**
 * eliminar.php - DELETE: borra un registro de reportes_agua
 *
 * Proyecto: Sistema Web PAEC - Agua (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 * Propósito: Eliminar la fila cuyo id llega por POST desde tabla.php.
 */

require_once 'connection.php';
require_once 'auth.php';

// Se exige POST (formulario) y no GET (enlace): un enlace de borrado podría
// ejecutarse por accidente, por un buscador o por un enlace malicioso.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método de solicitud no válido.");
}

requiere_admin(); // solo administradores pueden modificar o borrar
csrf_verificar();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    die("ID de registro no válido.");
}

try {
    // WHERE id = ? limita el borrado a un solo registro.
    $sql = "DELETE FROM reportes_agua WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: tabla.php?msg=eliminado");
    exit;

} catch (PDOException $e) {
    die("Error al eliminar el registro: " . htmlspecialchars($e->getMessage()));
}
