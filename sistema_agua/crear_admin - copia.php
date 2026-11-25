<?php
/**
 * crear_admin.php - Crear el primer administrador (borrar el archivo después de usarlo).
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */
// Crea el PRIMER administrador. Se bloquea solo cuando ya existe uno.
// IMPORTANTE: al terminar, BORRA este archivo del servidor.
require_once 'connection.php';
require_once 'auth.php';

$msg = ''; $ok = false;
try {
    $hayAdmin = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;
} catch (PDOException $ex) {
    die('Falta la tabla admins. Ejecuta sql/migracion_admins.sql en phpMyAdmin.');
}
if (!$hayAdmin && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $usuario = trim($_POST['usuario'] ?? '');
    $p1 = $_POST['password'] ?? ''; $p2 = $_POST['password2'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $usuario)) $msg = 'El usuario debe tener de 3 a 50 letras, números, punto, guion o guion bajo.';
    elseif (strlen($p1) < 8) $msg = 'La contraseña debe tener al menos 8 caracteres.';
    elseif ($p1 !== $p2) $msg = 'Las contraseñas no coinciden.';
    else {
        // password_hash guarda solo un resumen irreversible de la contraseña
        $pdo->prepare('INSERT INTO admins (usuario, password_hash) VALUES (?, ?)')
            ->execute([$usuario, password_hash($p1, PASSWORD_DEFAULT)]);
        $ok = true;
    }
}
$titulo = 'Crear administrador';
require 'inc/cabecera.php';
?>
<div class="panel mx-auto" style="max-width: 440px;">
    <h1 class="h2">Crear administrador</h1>
    <?php if ($ok): ?>
        <div class="alert alert-success">Administrador creado. <strong>Ahora borra el archivo crear_admin.php.</strong></div>
        <a class="btn btn-primario" href="login.php">Ir a iniciar sesión</a>
    <?php elseif ($hayAdmin): ?>
        <div class="alert alert-danger">Ya existe un administrador. Borra el archivo crear_admin.php del servidor.</div>
    <?php else: ?>
        <?php if ($msg): ?><div class="alert alert-danger"><?php echo e($msg); ?></div><?php endif; ?>
        <form method="POST" action="crear_admin.php">
            <?php echo csrf_campo(); ?>
            <div class="mb-3"><label class="form-label" for="usuario">Usuario</label>
                <input class="form-control" type="text" name="usuario" id="usuario" required></div>
            <div class="mb-3"><label class="form-label" for="password">Contraseña (mínimo 8 caracteres)</label>
                <input class="form-control" type="password" name="password" id="password" autocomplete="new-password" required></div>
            <div class="mb-3"><label class="form-label" for="password2">Repite la contraseña</label>
                <input class="form-control" type="password" name="password2" id="password2" autocomplete="new-password" required></div>
            <button type="submit" class="btn btn-primario w-100">Crear administrador</button>
        </form>
    <?php endif; ?>
</div>
<?php require 'inc/pie.php'; ?>
