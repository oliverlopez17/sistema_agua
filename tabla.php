<?php
/**
 * tabla.php - Lista de reportes (READ) con editar y eliminar. Solo administradores.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */
require_once 'auth.php';
requiere_admin(); // solo administradores ven los reportes
require_once 'consultar.php'; // deja listo $stmt con todos los registros

// Lista fija de mensajes: nunca se imprime texto que venga directo de la URL.
$mensajes = ['actualizado' => 'Registro actualizado correctamente.', 'eliminado' => 'Registro eliminado correctamente.'];
$msg = $_GET['msg'] ?? '';
$titulo = 'Reportes';
require 'inc/cabecera.php';
?>
<h1 class="h2 mb-3">Reportes recibidos</h1>
<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-success" role="alert"><?php echo $mensajes[$msg]; ?></div>
<?php endif; ?>

<table class="table tabla-admin align-middle">
    <thead><tr><th>Fecha</th><th>Nombre</th><th>Tipo</th><th>Ubicación</th><th>Comentario</th><th>Acción</th></tr></thead>
    <tbody>
    <?php $hay = false; while ($row = $stmt->fetch()): $hay = true; ?>
        <tr>
            <td data-label="Fecha"><?php echo e($row['fecha']); ?></td>
            <td data-label="Nombre"><?php echo e($row['nombre']); ?></td>
            <td data-label="Tipo"><span class="etiqueta etiqueta-<?php echo e($row['tipo_accion']); ?>">
                <?php echo $row['tipo_accion'] === 'fuga' ? 'Fuga' : 'Propuesta'; ?></span></td>
            <td data-label="Ubicación"><?php echo e($row['ubicacion']); ?></td>
            <td data-label="Comentario"><?php echo e($row['detalle']); ?></td>
            <td class="acciones text-nowrap">
                <a href="editar.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-alerta">Editar</a>
                <form action="eliminar.php" method="POST" class="d-inline"
                      onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">
                    <?php echo csrf_campo(); ?>
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-secundario">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    <?php if (!$hay): ?><tr><td colspan="6" class="text-center">Aún no hay reportes.</td></tr><?php endif; ?>
    </tbody>
</table>
<?php require 'inc/pie.php'; ?>
