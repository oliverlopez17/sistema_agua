<?php
/**
 * actualizar.php - UPDATE: modifica un registro existente
 *
 * Proyecto: Sistema Web PAEC - Agua (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 * Propósito: Recibir los datos de editar.php, validarlos y actualizar la fila.
 */

require_once 'connection.php';
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método de solicitud no válido.");
}

requiere_admin(); // solo administradores pueden modificar o borrar
csrf_verificar();

// El id debe ser un entero positivo; filter_var rechaza texto o intentos de manipulación.
$id          = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$nombre      = trim($_POST['nombre'] ?? '');
$tipo_accion = trim($_POST['tipo'] ?? '');
$ubicacion   = trim($_POST['ubicacion'] ?? '');
$estado      = trim($_POST['estado'] ?? 'pendiente');
$detalle     = trim($_POST['comentario'] ?? '');

if ($id === false || $id === null || $nombre === '' || $tipo_accion === '' || $ubicacion === '' || $estado === '' || $detalle === '') {
    die("Error: Todos los campos son obligatorios.");
}

if (mb_strlen($nombre) > 100 || mb_strlen($ubicacion) > 150) {
    die("Error: El nombre (máx. 100) o la ubicación (máx. 150) son demasiado largos.");
}

$tipos_permitidos = ['fuga', 'propuesta'];
if (!in_array($tipo_accion, $tipos_permitidos, true)) {
    die("Error: Tipo de acción no válido.");
}

if (!in_array($estado, ['pendiente', 'atendido'], true)) {
    die("Error: Estado no válido.");
}

try {
    // El WHERE id = ? es indispensable: sin él se modificarían TODOS los registros.
    // La fecha no se toca para conservar cuándo se hizo el reporte original.
    $sql = "UPDATE reportes_agua
            SET nombre = ?, tipo_accion = ?, ubicacion = ?, estado = ?, detalle = ?
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $tipo_accion, $ubicacion, $estado, $detalle, $id]);

    header("Location: tabla.php?msg=actualizado");
    exit;

} catch (PDOException $e) {
    die("Error al actualizar el registro: " . htmlspecialchars($e->getMessage()));
}
