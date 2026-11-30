<?php
/**
 * exportar_csv.php - Exportación de reportes a formato CSV para administradores.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */

require_once 'auth.php';
requiere_admin(); // Solo los administradores pueden descargar reportes
require_once 'connection.php';

// Definir cabeceras para forzar la descarga del archivo CSV
$filename = 'reportes_agua_' . date('Y-m-d_H-i-s') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// Abrir el puntero de salida de PHP
$output = fopen('php://output', 'w');

// Escribir el BOM de UTF-8 para que Microsoft Excel abra el archivo con la codificación correcta
fputs($output, "\xEF\xBB\xBF");

// Escribir la fila de encabezados
fputcsv($output, ['ID', 'Fecha', 'Nombre', 'Tipo', 'Ubicación', 'Estado', 'Comentario/Detalle']);

// Consultar todos los reportes de la base de datos
try {
    $stmt = $pdo->query("SELECT id, fecha, nombre, tipo_accion, ubicacion, estado, detalle FROM reportes_agua ORDER BY fecha DESC, id DESC");
    while ($row = $stmt->fetch()) {
        fputcsv($output, [
            $row['id'],
            $row['fecha'],
            $row['nombre'],
            $row['tipo_accion'] === 'fuga' ? 'Fuga' : 'Propuesta',
            $row['ubicacion'],
            ucfirst($row['estado'] ?? 'pendiente'),
            $row['detalle']
        ]);
    }
} catch (PDOException $e) {
    // Si hay un error, no se interrumpe feamente la descarga CSV ya iniciada
}

fclose($output);
exit;
