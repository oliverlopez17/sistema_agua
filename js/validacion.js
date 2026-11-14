/**
 * validacion.js - Validación del formulario (frontend)
 *
 * Proyecto: Sistema Web PAEC - Agua (COBAO Plantel 11 Ejutla)
 * Materia:  TIC's - Quinto semestre, 2026-B
 * Autores:  Jordan Pacheco García, Oliver Martínez López, Francisco Río Rodríguez,
 *           Santiago Neftalí Vázquez Aquino, Lisbeth Jazmín Cruz Santiago,
 *           Mauro Alejandro Cruz Carmona
 * Fecha:    12/11/2026
 * Propósito: Evitar envíos con campos vacíos, mostrar el aviso de error en pantalla
 *            y preseleccionar el tipo según el botón elegido en el inicio.
 * Nota: el aviso de ÉXITO lo muestra tabla.php después de que el servidor
 *       guardó el registro; aquí no se puede saber si el guardado funcionó.
 */

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('registroForm');
    if (!form) return;

    const avisoError = document.getElementById('avisoError');

    // Si la URL trae ?tipo=fuga o ?tipo=propuesta, se deja elegida esa opción.
    const tipoUrl = new URLSearchParams(window.location.search).get('tipo');
    const selectTipo = document.getElementById('tipo');
    if (tipoUrl === 'fuga' || tipoUrl === 'propuesta') {
        selectTipo.value = tipoUrl;
    }

    form.addEventListener('submit', function (e) {
        const nombre = document.getElementById('nombre').value.trim();
        const ubicacion = document.getElementById('ubicacion').value.trim();
        const comentario = document.getElementById('comentario').value.trim();

        // trim() evita que un campo con solo espacios cuente como lleno.
        if (!nombre || !ubicacion || !comentario) {
            e.preventDefault(); // cancela el envío al servidor
            avisoError.textContent = 'Por favor, llena todos los campos antes de enviar.';
            avisoError.classList.remove('d-none');
            return;
        }

        avisoError.classList.add('d-none');
    });
});
