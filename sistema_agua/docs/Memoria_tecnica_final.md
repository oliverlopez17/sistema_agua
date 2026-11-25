# MEMORIA TÉCNICA: SISTEMA WEB PAEC - AGUA

## 1. Portada Institucional
- **Institución:** COBAO Plantel 11 Ejutla
- **Proyecto:** Sistema de Información Web para el PAEC (Campaña de concientización para el uso eficiente del Agua)
- **Materia:** TIC's
- **Semestre:** Quinto Semestre 2026-B
- **Equipo de Desarrollo:** Jordan Pacheco García, Oliver Martínez López, Francisco Río Rodríguez, Santiago Neftalí Vázquez Aquino, Lisbeth Jazmín Cruz Santiago, Mauro Alejandro Cruz Carmona.
- **Fecha:** 24 de noviembre de 2026

---

## 2. Planteamiento del Problema (PAEC)
En el COBAO Plantel 11 Ejutla, el Programa de Acción para el Eficiente Consumo del Agua (PAEC) busca fomentar una cultura de ahorro y cuidado de los recursos hídricos. Sin embargo, se ha detectado una problemática administrativa: la ausencia de un medio formal y centralizado para gestionar reportes de desperfectos (fugas) y recibir propuestas de mejora por parte de los alumnos. 

La falta de este canal provoca que las fugas pasen desapercibidas y que las iniciativas estudiantiles no sean escuchadas. Por lo tanto, se diseñó este sistema web para sistematizar esta información, permitiendo una respuesta más ágil y un control eficiente de los datos recolectados, apoyando así directamente los objetivos del PAEC en nuestra comunidad escolar.

---

## 3. Requerimientos
### Funcionales
1.  **Registro de reportes:** El usuario puede enviar reportes de fugas o propuestas de ahorro mediante un formulario interactivo.
2.  **Visualización:** El comité administrador puede consultar todos los reportes almacenados en una tabla dinámica.
3.  **Gestión (CRUD):** El administrador tiene la capacidad de editar o eliminar registros existentes para mantener la información actualizada.
4.  **Autenticación:** Acceso restringido al módulo administrativo mediante usuario y contraseña cifrada.

### No Funcionales
1.  **Diseño responsivo:** Interfaz adaptable a computadoras de escritorio y dispositivos móviles mediante el uso de Bootstrap.
2.  **Seguridad:** Implementación de protección contra inyección SQL (mediante sentencias preparadas PDO) y protección contra ataques CSRF.
3.  **Usabilidad:** Interfaz con una paleta de colores institucional (azules y verdes) enfocada en la temática ecológica.

---

## 4. Diseño del Sistema
### Diagrama Entidad-Relación (DER)
El sistema utiliza dos tablas principales:
*   **`reportes_agua`**: Almacena la información de cada reporte (`id`, `nombre`, `tipo_accion` [ENUM: fuga/propuesta], `ubicacion`, `detalle`, `fecha`).
*   **`admins`**: Almacena las credenciales de los administradores (`id`, `usuario`, `password_hash`).

### Arquitectura de Flujo
1.  **Captura:** El usuario accede a `formulario.php`, se validan los campos en el cliente con `validacion.js` y se envían vía POST a `guardar.php`.
2.  **Procesamiento:** El backend (`guardar.php`) utiliza `connection.php` (PDO) para realizar la inserción segura en MySQL.
3.  **Gestión:** Los administradores acceden mediante `login.php` y gestionan los datos en `tabla.php`, utilizando las operaciones `editar.php` y `eliminar.php`.

---

## 5. Conclusiones y Reflexión
El desarrollo de este Producto Mínimo Viable (MVP) permitió integrar las competencias técnicas de programación en ambiente web (PHP, MySQL, HTML, CSS y JavaScript) en un escenario real. 

**Reflexión técnica:** La mayor dificultad superada fue garantizar la seguridad en la conexión a la base de datos y la validación de los formularios. La implementación de sentencias preparadas con PDO fue clave para evitar vulnerabilidades. El impacto social es significativo: el sistema trasciende el código al proporcionar una herramienta tangible que facilita la comunicación entre la comunidad estudiantil y las autoridades del plantel para cuidar el recurso vital: el agua.
