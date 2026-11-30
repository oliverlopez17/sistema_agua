<?php
/**
 * formulario.php - Formulario público para reportar fugas o enviar propuestas.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */
require_once 'auth.php';
$titulo = 'Reportar';
$extra_js = 'js/validacion.js';
require 'inc/cabecera.php';
?>
<div class="panel mx-auto" style="max-width: 640px;">
    <h1 class="h2">Nuevo reporte</h1>

    <?php if (($_GET['ok'] ?? '') === '1'): ?>
        <div class="alert alert-success" role="alert">¡Reporte enviado! Gracias por cuidar el agua.</div>
    <?php endif; ?>
    <!-- Aquí js/validacion.js muestra los avisos de error -->
    <div id="avisoError" class="alert alert-danger d-none" role="alert"></div>

    <form id="registroForm" action="guardar.php" method="POST" novalidate>
        <?php echo csrf_campo(); ?>
        <!-- Campo trampa: las personas no lo ven, los robots de spam sí lo llenan -->
        <div class="honeypot" aria-hidden="true"><input type="text" name="web" tabindex="-1" autocomplete="off"></div>
        <div class="mb-3">
            <label class="form-label" for="nombre">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre" maxlength="100" autocomplete="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="tipo">Tipo</label>
            <select class="form-select" name="tipo" id="tipo">
                <option value="fuga">Reportar fuga</option>
                <option value="propuesta">Enviar propuesta</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="ubicacion">Ubicación</label>
            <input type="text" class="form-control" name="ubicacion" id="ubicacion" maxlength="150" placeholder="Ej. baños del segundo piso" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="comentario">Comentario</label>
            <textarea class="form-control" name="comentario" id="comentario" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primario">Enviar reporte</button>
        <a href="index.php" class="btn btn-secundario">Volver</a>
    </form>
</div>
<?php require 'inc/pie.php'; ?>
