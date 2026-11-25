<?php
/**
 * login.php - Inicio de sesión de administradores.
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
if (es_admin()) { header('Location: tabla.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    try {
        $st = $pdo->prepare('SELECT id, password_hash FROM admins WHERE usuario = ?');
        $st->execute([$usuario]);
        $admin = $st->fetch();
    } catch (PDOException $ex) {
        die('Falta la tabla admins. Ejecuta sql/migracion_admins.sql en phpMyAdmin.');
    }
    // password_verify compara contra el hash guardado: la contraseña nunca se almacena en texto plano.
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true); // nuevo id de sesión al entrar (evita fijación de sesión)
        $_SESSION['admin_id'] = (int)$admin['id'];
        header('Location: tabla.php');
        exit;
    }
    usleep(600000); // pausa de 0.6 s: vuelve lentos los intentos de adivinar contraseñas
    // Mismo mensaje exista o no el usuario, para no revelar qué usuarios hay.
    $error = 'Usuario o contraseña incorrectos.';
}
$titulo = 'Acceso admin';
require 'inc/cabecera.php';
?>
<div class="panel mx-auto" style="max-width: 440px;">
    <h1 class="h2">Acceso para administradores</h1>
    <p>Solo el comité del PAEC puede consultar los reportes.</p>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo e($error); ?></div><?php endif; ?>
    <form method="POST" action="login.php">
        <?php echo csrf_campo(); ?>
        <div class="mb-3">
            <label class="form-label" for="usuario">Usuario</label>
            <input class="form-control" type="text" name="usuario" id="usuario" autocomplete="username" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Contraseña</label>
            <input class="form-control" type="password" name="password" id="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-primario w-100">Entrar</button>
    </form>
</div>
<?php require 'inc/pie.php'; ?>
