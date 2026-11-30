# Sistema Web PAEC - Agua (COBAO Plantel 11 Ejutla)

Proyecto integrador de TIC's, quinto semestre 2026-B. Sistema para reportar fugas de agua
y recibir propuestas de ahorro en el plantel.

## Cómo ejecutarlo (XAMPP o Laragon)
1. Copia esta carpeta (`sistema_agua`) en `htdocs` (XAMPP) o `www` (Laragon).
2. Inicia **Apache** y **MySQL**.
3. En phpMyAdmin (`http://localhost/phpmyadmin`) abre **Importar** y selecciona `sql/esquema.sql`.
4. Abre `http://localhost/sistema_agua/`.

## Estructura
| Ruta | Contenido |
|---|---|
| `index.php` | Inicio de la campaña |
| `formulario.html` | Formulario de registro (valida con `js/validacion.js`) |
| `tabla.php` | Lista de registros, editar y eliminar |
| `guardar.php` / `consultar.php` / `actualizar.php` / `eliminar.php` / `editar.php` | Operaciones CRUD |
| `connection.php` | Conexión PDO a MySQL (usuario `root`, sin contraseña) |
| `css/`, `js/`, `img/`, `sql/` | Estilos, scripts, imágenes y script de base de datos |
| `docs/` | Memoria técnica, manual de usuario y bitácora |

## Acceso de administradores
- La tabla de reportes (`tabla.php`, editar y eliminar) solo es visible con sesión de administrador.
- Primera vez: abre `http://localhost/sistema_agua/crear_admin.php`, crea el usuario y **borra ese archivo**.
- Si ya tenías la base de datos: importa `sql/migracion_admins.sql` (no duplica reportes).
- Las carpetas `sql/`, `docs/` e `inc/` se bloquean con `.htaccess` (solo funciona en Apache).
