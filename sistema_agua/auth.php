<?php
/**
 * auth.php - Sesión segura, control de acceso de administradores y protección CSRF.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */
// Sesión segura, control de acceso de administradores y protección CSRF.
if (session_status() === PHP_SESSION_NONE) {
    // "secure" solo si hay HTTPS (también detrás de un proxy como Render o Cloudflare)
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    // httponly: JavaScript no puede leer la cookie de sesión. samesite: no se envía desde otros sitios.
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $https]);
    session_start();
}

function es_admin() { return !empty($_SESSION['admin_id']); }

// Páginas de administración: quien no inició sesión es enviado al login.
function requiere_admin() {
    if (!es_admin()) { header('Location: login.php'); exit; }
}

// Escapa texto antes de imprimirlo en HTML (evita XSS).
function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }

// CSRF: cada formulario POST lleva un token secreto que un sitio externo no puede adivinar.
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_campo() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_verificar() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        die('La sesión caducó o la solicitud no es válida. Regresa e inténtalo de nuevo.');
    }
}
