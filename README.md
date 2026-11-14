# AquaReport - PAEC 💧

**AquaReport** es una plataforma web para la gestión responsable del agua en el **COBAO Plantel 11 Ejutla**. Permite a la comunidad estudiantil reportar fugas de agua en tiempo real y proponer soluciones innovadoras de ahorro, facilitando la labor del comité del **PAEC**.

![AquaReport](img/gota.svg)

## ✨ Características principal
- **Reporte de fugas**: Registro detallado de la ubicación y el problema.
- **Propuestas de ahorro**: Espacio para compartir ideas de cuidado del agua.
- **Panel Administrativo**: Gestión de reportes (Pendiente/Atendido), búsqueda y paginación.
- **Exportación de Datos**: Generación de reportes en formato CSV.
- **Diseño Responsivo**: Experiencia optimizada para móviles con estética minimalista.

## 🛠️ Tecnologías utilizadas
- **Backend**: PHP 8.x + PDO (Seguridad contra Inyección SQL).
- **Base de Datos**: MySQL / MariaDB.
- **Frontend**: HTML5, CSS3 (Bootstrap 5.3) y JavaScript (Vanilla JS).
- **Diseño**: Estética minimalista Apple-style, tipografía Inter.

## 🚀 Instalación local (XAMPP / Laragon)

1. **Clonar el repositorio**:
   ```bash
   git clone https://github.com/TU_USUARIO/sistema_agua.git
   ```
2. **Ubicar el proyecto**:
   Copia la carpeta en `htdocs` (XAMPP) o `www` (Laragon).
3. **Configurar la base de datos**:
   - Accede a `phpMyAdmin`.
   - Crea una base de datos llamada `db_agua_paec`.
   - Importa el archivo `sql/esquema.sql`.
   - **Importante**: Si ya tienes la base de datos previa, importa `sql/migracion_estado.sql` para añadir la columna de estados.
4. **Abrir en el navegador**:
   Entra a `http://localhost/sistema_agua/`.

## 🛡️ Acceso Administrativo
- Para gestionar los reportes, inicia sesión en `login.php`.
- Si es la primera ejecución, usa `crear_admin.php` para generar el primer usuario y **borra el archivo después**.

---
*Proyecto integrador desarrollado por alumnos del COBAO Plantel 11 Ejutla - TIC's Quinto Semestre 2026-B.*
🤖 Generado con [Claude Code](https://claude.com)
