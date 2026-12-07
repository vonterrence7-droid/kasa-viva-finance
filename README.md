# Control Financiero (versión esencial)

Herramienta simple en PHP + MySQL para control financiero: Proyectos, Gastos, Ingresos y Resumen con balance por proyecto, exportable a Excel.

Instalación y uso: ver [LEEME.md](LEEME.md).

## Estructura

- `index.php`, `login.php`, `logout.php`: interfaz y acceso
- `api/`: endpoints de proyectos, gastos e ingresos
- `db.php`, `auth_api.php`, `auth_page.php`: conexión y autenticación
- `schema.sql`: tablas de la base de datos
- `config.example.php`: plantilla de configuración (copiar a `config.php`)

## Seguridad

`config.php` contiene credenciales y está en `.gitignore`. No subirlo al repositorio.
