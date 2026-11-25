<?php
/**
 * connection.php - Conexión a la base de datos MySQL
 *
 * Proyecto: Sistema Web PAEC - Agua (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 * Propósito: Crear el objeto $pdo que usan todos los demás scripts PHP.
 */

// Datos del servidor. Con XAMPP/Laragon el usuario es "root" y no tiene contraseña.
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_agua_paec');
define('DB_USER', 'root');
define('DB_PASS', ''); // Cambiar si el servidor usa contraseña

try {
    // Se usa PDO (y no mysqli) porque permite sentencias preparadas con la misma
    // sintaxis para cualquier motor y lanza excepciones que podemos capturar.
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            // Lanzar excepciones ante errores SQL en lugar de fallar en silencio
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Devolver los registros como arreglos asociativos: $row['nombre']
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Preparar las consultas en el servidor MySQL (más seguro contra inyección SQL)
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // Si no hay conexión no tiene caso seguir: se detiene y se informa el motivo.
    // (En un sistema real se mostraría un mensaje genérico y el detalle iría a un log.)
    die("Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage()));
}
