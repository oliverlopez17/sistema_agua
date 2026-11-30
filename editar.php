<?php
/**
 * editar.php - Formulario de edición de un reporte. Solo administradores.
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
requiere_admin();

// El id llega por la URL: se verifica que sea un entero positivo.
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$row = null; $error = '';
if (!$id) { $error = 'ID de registro no válido.'; }
else {
    $st = $pdo->prepare('SELECT * FROM reportes_agua WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) $error = 'Registro no encontrado.';
}
$titulo = 'Editar reporte';
require 'inc/cabecera.php';
?>
<div class="panel mx-auto" style="max-width: 640px;">
<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
    <a href="tabla.php" class="btn btn-secundario">Volver</a>
<?php else: ?>
    <h1 class="h2">Editar reporte</h1>
    <form action="actualizar.php" method="POST">
        <?php echo csrf_campo(); ?>
        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
        <div class="mb-3"><label class="form-label" for="nombre">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre" maxlength="100" value="<?php echo e($row['nombre']); ?>" required></div>
        <div class="mb-3"><label class="form-label" for="tipo">Tipo</label>
            <select class="form-select" name="tipo" id="tipo">
                <option value="fuga" <?php echo $row['tipo_accion'] === 'fuga' ? 'selected' : ''; ?>>Reportar fuga</option>
                <option value="propuesta" <?php echo $row['tipo_accion'] === 'propuesta' ? 'selected' : ''; ?>>Enviar propuesta</option>
            </select></div>
        <div class="mb-3"><label class="form-label" for="ubicacion">Ubicación</label>
            <input type="text" class="form-control" name="ubicacion" id="ubicacion" maxlength="150" value="<?php echo e($row['ubicacion']); ?>" required></div>
        <div class="mb-3"><label class="form-label" for="estado">Estado</label>
            <select class="form-select" name="estado" id="estado">
                <option value="pendiente" <?php echo ($row['estado'] ?? 'pendiente') === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                <option value="atendido" <?php echo ($row['estado'] ?? '') === 'atendido' ? 'selected' : ''; ?>>Atendido</option>
            </select></div>
        <div class="mb-3"><label class="form-label" for="comentario">Comentario</label>
            <textarea class="form-control" name="comentario" id="comentario" rows="4" required><?php echo e($row['detalle']); ?></textarea></div>
        <button type="submit" class="btn btn-primario">Actualizar</button>
        <a href="tabla.php" class="btn btn-secundario">Volver</a>
    </form>
<?php endif; ?>
</div>
<?php require 'inc/pie.php'; ?>
