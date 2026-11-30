# MEMORIA TÉCNICA: SISTEMA WEB PAEC - AGUA

## 1. Portada Institucional
(Rellena con tus datos)
- **Institución:** COBAO Plantel 11 Ejutla
- **Proyecto:** Sistema de Información Web para el PAEC (Uso Eficiente del Agua)
- **Materia:** TIC's
- **Semestre:** Quinto Semestre 2026-B
- **Alumnos:** [Tu Nombre]
- **Fecha:** 11 de noviembre de 2026

---

## 2. Planteamiento del Problema (PAEC)
En el Plantel 11 Ejutla del COBAO, se ha detectado que la falta de un canal centralizado para reportar desperfectos de infraestructura hidráulica (fugas) y la escasa participación de la comunidad escolar en proponer ideas para el ahorro, dificultan la implementación eficiente del Programa de Acción para el Eficiente Consumo del Agua (PAEC). Actualmente, los reportes se pierden o no se atienden con celeridad por falta de un registro digital, y las propuestas de mejora de los estudiantes no tienen un medio formal de recepción.

---

## 3. Requerimientos
### Funcionales
- Registrar nuevos reportes de fugas y propuestas de ahorro.
- Visualizar todos los registros en una tabla dinámica.
- Editar la información de un reporte o propuesta existente.
- Eliminar registros obsoletos o incorrectos.

### No Funcionales
- Diseño responsivo (adaptable a móviles y computadoras).
- Interfaz intuitiva basada en estándares institucionales (colores ecológicos).
- Conexión segura a base de datos mediante PDO.

---

## 4. Diseño del Sistema
### Diagrama Entidad-Relación (DER)
Tabla `reportes_agua` (id: INT, nombre: VARCHAR, tipo_accion: ENUM, ubicacion: VARCHAR, detalle: TEXT, fecha: TIMESTAMP).

### Wireframes
1. **Inicio:** Título de campaña y botones de acción (Registrar, Ver Registros).
2. **Formulario:** Campos de entrada validados para nombre, tipo, ubicación y detalle.
3. **Tabla:** Listado ordenado por fecha con acciones de editar y eliminar.

---

## 5. Conclusiones y Reflexión
(La conclusión técnica que redactamos anteriormente sobre el éxito del MVP y las dificultades técnicas superadas.)

---

## 6. Manual de Usuario (Guía rápida)
1. **Ingreso:** Entrar a `http://localhost/sistema_agua/`.
2. **Registro:** Clic en "Registrar Fuga" o "Enviar Propuesta", llenar campos y presionar "Enviar".
3. **Consulta:** Clic en "Ver Registros" para observar la lista completa.
4. **Edición/Eliminación:** Usar los botones correspondientes en cada fila de la tabla.

---

## 7. Bitácora de Trabajo
| Semana | Actividad |
| :--- | :--- |
| 1 | Diagnóstico, requisitos, diseño de DER y wireframes. |
| 2 | Desarrollo Frontend (HTML5, CSS3, JS). |
| 3 | Configuración MySQL y Backend (PHP CRUD). |
| 4 | Pruebas de integración, redacción final y despliegue. |
