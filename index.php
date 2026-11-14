<?php
/**
 * index.php - Portada de AquaReport: mensaje de campaña y accesos al formulario.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */
require_once 'auth.php';
$titulo = 'Inicio';
require 'inc/cabecera.php';
?>
<section class="hero">
    <img class="hero-gota" src="img/gota.svg" alt="">
    <h1>Cada <span class="acento">gota</span> cuenta.</h1>
    <p class="lead">Reporta fugas y propone soluciones para cuidar el agua.</p>
    <div class="mt-4">
        <a href="formulario.php?tipo=fuga" class="btn btn-primario me-2">Reportar una fuga</a>
        <a href="formulario.php?tipo=propuesta" class="btn btn-secundario">Proponer una solución</a>
    </div>
</section>

<section class="row g-3 mt-2" aria-label="Qué puedes hacer">
    <div class="col-12 col-md-4">
        <a class="tarjeta" href="formulario.php?tipo=fuga">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C12 2 5 10 5 15a7 7 0 0 0 14 0C19 10 12 2 12 2z"/></svg>
            <h3>Reporta fugas</h3><p>Ayuda a detectar y resolver problemas en el plantel.</p>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <a class="tarjeta" href="formulario.php?tipo=propuesta">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>
            <h3>Propón soluciones</h3><p>Comparte tus ideas para un mejor uso del agua.</p>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <div class="tarjeta">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4C9 4 4 9 4 15c0 1.7.5 3 1.2 4C6 14 10 11 14 10c-3 2-5 5-6 9 8 1 12-5 12-15z"/></svg>
            <h3>Cuida el agua</h3><p>Pequeñas acciones, gran impacto.</p>
        </div>
    </div>
</section>
<?php require 'inc/pie.php'; ?>
