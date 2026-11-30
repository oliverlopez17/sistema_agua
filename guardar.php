<?php
/**
 * guardar.php - CREATE: inserta un nuevo registro en reportes_agua
 *
 * Proyecto: Sistema Web PAEC - Agua (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 * Propósito: Recibir los datos de formulario.php, validarlos en el servidor
 *            y guardarlos con una sentencia preparada.
 */

require_once 'connection.php';
require_once 'auth.php';

// Solo se acepta POST: si alguien abre guardar.php escribiendo la URL no debe pasar nada.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método de solicitud no válido.");
}

csrf_verificar(); // token de formulario: rechaza envíos hechos desde otros sitios

// Campo trampa del formulario: si viene lleno es un robot. Se finge éxito y no se guarda nada.
if (!empty($_POST['web'])) { header("Location: formulario.php?ok=1"); exit; }

// trim() quita espacios sobrantes; "?? ''" evita errores si el campo no llegó.
$nombre      = trim($_POST['nombre'] ?? '');
$tipo_accion = trim($_POST['tipo'] ?? '');
$ubicacion   = trim($_POST['ubicacion'] ?? '');
$detalle     = trim($_POST['comentario'] ?? '');

// Se compara con '' y no con empty() porque empty("0") es verdadero y rechazaría
// un dato válido. Además esta validación es obligatoria aunque ya exista la de
// JavaScript: el navegador del usuario puede modificarse o desactivarse.
if ($nombre === '' || $tipo_accion === '' || $ubicacion === '' || $detalle === '') {
    die("Error: Todos los campos son obligatorios.");
}

// Los límites coinciden con VARCHAR(100) y VARCHAR(150) de la tabla;
// mb_strlen cuenta bien los acentos y la ñ.
if (mb_strlen($nombre) > 100 || mb_strlen($ubicacion) > 150) {
    die("Error: El nombre (máx. 100) o la ubicación (máx. 150) son demasiado largos.");
}

// Lista blanca: el campo ENUM de MySQL solo admite estos valores.
$tipos_permitidos = ['fuga', 'propuesta'];
if (!in_array($tipo_accion, $tipos_permitidos, true)) {
    die("Error: Tipo de acción no válido.");
}

try {
    // Los signos ? son marcadores: los datos viajan separados de la consulta,
    // así que un texto como "'; DROP TABLE..." se guarda como texto, no se ejecuta.
    // La columna fecha se llena sola (DEFAULT CURRENT_TIMESTAMP).
    $sql = "INSERT INTO reportes_agua (nombre, tipo_accion, ubicacion, detalle)
            VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $tipo_accion, $ubicacion, $detalle]);

    // El aviso de éxito lo muestra formulario.php cuando el guardado ya ocurrió de verdad.
    header("Location: formulario.php?ok=1");
    exit;

} catch (PDOException $e) {
    die("Error al guardar el registro: " . htmlspecialchars($e->getMessage()));
}
