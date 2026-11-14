<?php
/**
 * inc/cabecera.php - Cabecera y menú comunes a todas las páginas.
 *
 * Proyecto: Sistema Web AquaReport - PAEC (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López,
 *           Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino,
 *           Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 */
// Cabecera común: <head>, barra de navegación y apertura de <main>.
// Cada página define antes $titulo y carga auth.php.
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title><?php echo e($titulo ?? 'AquaReport'); ?> - AquaReport</title>
    <link rel="icon" type="image/svg+xml" href="img/gota.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-md barra">
        <div class="container">
            <a class="navbar-brand marca" href="index.php">
                <img src="img/logo_cobao.png" alt="COBAO" width="28" height="28" class="me-1" style="object-fit: contain;" onerror="this.style.display='none'">
                <img src="img/gota.svg" alt="" width="26" height="26">Aqua<span>Report</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-md-center gap-md-1">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="formulario.php?tipo=fuga">Reportar fuga</a></li>
                    <li class="nav-item"><a class="nav-link" href="formulario.php?tipo=propuesta">Proponer solución</a></li>
                    <?php if (es_admin()): ?>
                    <li class="nav-item"><a class="nav-link" href="tabla.php">Reportes</a></li>
                    <li class="nav-item">
                        <form action="logout.php" method="POST" class="d-inline"><?php echo csrf_campo(); ?>
                            <button class="btn btn-sm btn-secundario ms-md-2" type="submit">Salir</button>
                        </form>
                    </li>
                    <?php else: ?>
                    <li class="nav-item"><a class="nav-link nav-admin" href="login.php">Acceso admin</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="container py-4">
