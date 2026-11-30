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
 * Mejoras: paginación, búsqueda, exportación CSV.
 */
require_once 'auth.php';
requiere_admin(); // solo administradores ven los reportes
require_once 'connection.php';

// Parámetros de búsqueda y paginación
$busca = trim($_GET['busca'] ?? '');
$porPagina = 10;
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$offset = ($pagina - 1) * $porPagina;

// Construir cláusula WHERE dinámica
$condiciones = [];
$params = [];
if ($busca !== '') {
    $condiciones[] = "(nombre LIKE ? OR ubicacion LIKE ? OR detalle LIKE ?)";
    $params = array_merge($params, ["%$busca%", "%$busca%", "%$busca%"]);
}
$where = $condiciones ? 'WHERE ' . implode(' AND ', $condiciones) : '';

// Contar total de registros (para la paginación)
$sqlCount = "SELECT COUNT(*) FROM reportes_agua $where";
$stmtCount = $pdo->prepare($sqlCount);
$stmtCount->execute($params);
$total = (int)$stmtCount->fetchColumn();
$paginas = max(1, (int)ceil($total / $porPagina));

// Consulta con paginación
$sql = "SELECT id, nombre, tipo_accion, ubicacion, detalle, fecha, estado
        FROM reportes_agua
        $where
        ORDER BY fecha DESC, id DESC
        LIMIT $porPagina OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// Lista fija de mensajes: nunca se imprime texto que venga directo de la URL.
$mensajes = [
    'actualizado' => 'Registro actualizado correctamente.',
    'eliminado' => 'Registro eliminado correctamente.',
    'estado_actualizado' => 'Estado actualizado correctamente.'
];
$msg = $_GET['msg'] ?? '';
$titulo = 'Reportes';
require 'inc/cabecera.php';
?>
<h1 class="h2 mb-3">Panel de Control AquaReport</h1>
<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $mensajes[$msg]; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
    <script>
        // Limpiar el mensaje de la URL al refrescar la página
        history.replaceState({}, document.title, window.location.pathname);
    </script>
<?php endif; ?>

<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-5">
        <input type="text" class="form-control" name="busca" value="<?php echo e($busca); ?>"
               placeholder="Buscar por nombre, ubicación o comentario">
    </div>
    <div class="col-12 col-md-2">
        <button type="submit" class="btn btn-primario w-100">Buscar</button>
    </div>
    <?php if ($busca !== ''): ?>
    <div class="col-12 col-md-2">
        <a href="tabla.php" class="btn btn-secundario w-100">Limpiar</a>
    </div>
    <?php endif; ?>
    <div class="col-12 col-md-3 text-end">
        <a href="exportar_csv.php" class="btn btn-secundario">Exportar CSV</a>
    </div>
</form>

<table class="table tabla-admin align-middle">
    <thead><tr><th>Fecha</th><th>Nombre</th><th>Tipo</th><th>Ubicación</th><th>Estado</th><th>Comentario</th><th>Acción</th></tr></thead>
    <tbody>
    <?php $hay = false; while ($row = $stmt->fetch()): $hay = true; ?>
        <tr>
            <td data-label="Fecha"><?php echo e($row['fecha']); ?></td>
            <td data-label="Nombre"><?php echo e($row['nombre']); ?></td>
            <td data-label="Tipo"><span class="etiqueta etiqueta-<?php echo e($row['tipo_accion']); ?>">
                <?php echo $row['tipo_accion'] === 'fuga' ? 'Fuga' : 'Propuesta'; ?></span></td>
            <td data-label="Ubicación"><?php echo e($row['ubicacion']); ?></td>
            <td data-label="Estado">
                <span class="etiqueta etiqueta-<?php echo e($row['estado']); ?>">
                    <?php echo ucfirst(e($row['estado'])); ?>
                </span>
            </td>
            <td data-label="Comentario"><?php echo e($row['detalle']); ?></td>
            <td class="acciones text-nowrap">
                <form action="cambiar_estado.php" method="POST" class="d-inline">
                    <?php echo csrf_campo(); ?>
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                    <input type="hidden" name="nuevo_estado" value="<?php echo $row['estado'] === 'pendiente' ? 'atendido' : 'pendiente'; ?>">
                    <button type="submit" class="btn btn-sm btn-primario">
                        <?php echo $row['estado'] === 'pendiente' ? 'Atender' : 'Pendiente'; ?>
                    </button>
                </form>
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
    <?php if (!$hay): ?><tr><td colspan="7" class="text-center">Aún no hay reportes<?php if ($busca): ?> que coincidan con "<?php echo e($busca); ?>"<?php endif; ?>.</td></tr><?php endif; ?>
    </tbody>
</table>

<!-- Paginación -->
<?php if ($paginas > 1): ?>
<nav aria-label="Paginación" class="mt-3">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $paginas; $i++): ?>
        <li class="page-item <?php echo $i === $pagina ? 'active' : ''; ?>">
            <a class="page-link" href="tabla.php?pagina=<?php echo $i; ?><?php echo $busca !== '' ? '&busca=' . urlencode($busca) : ''; ?>">
                <?php echo $i; ?>
            </a>
        </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<?php require 'inc/pie.php'; ?>