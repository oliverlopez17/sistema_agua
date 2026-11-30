<?php
/**
 * inc/pie.php - Pie común y scripts de todas las páginas.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */
?>
</main>
<footer class="pie">
    <div class="container text-center">
        <p class="mb-1">Por una comunidad más responsable con el agua</p>
        <p class="mb-0 small">PAEC · COBAO Plantel 11 Ejutla</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($extra_js)) echo '<script src="' . e($extra_js) . '"></script>'; ?>
</body>
</html>
