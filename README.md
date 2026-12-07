# Control Financiero (versión esencial)

Herramienta simple en PHP + MySQL para el control financiero de un emprendimiento: Proyectos, Gastos, Ingresos y un Resumen con balance por proyecto, exportable a Excel. Pensada para instalar en cualquier hosting compartido (cPanel) en 10 minutos, y para ponerle el nombre de cualquier empresa.

> **Proyecto nuevo.** Publicado en diciembre de 2026. Todavía no tiene descargas, estrellas ni usuarios registrados. Si te sirve, úsalo y cuéntanos cómo te fue: eso es lo que lo hará crecer.

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7+ o MariaDB 10.2+
- Hosting con PHP + MySQL (cPanel, Bluehost o similar)
- Navegador moderno (la exportación a Excel se hace en el navegador)

## Instalación

Ver [LEEME.md](LEEME.md): crear la base de datos, importar `schema.sql`, copiar `config.example.php` a `config.php` con tus datos, subir los archivos y entrar con la contraseña.

## Estructura

- `index.php`, `login.php`, `logout.php`: interfaz y acceso
- `api/`: endpoints de proyectos, gastos e ingresos
- `db.php`, `auth_api.php`, `auth_page.php`: conexión y autenticación
- `schema.sql`: tablas de la base de datos
- `config.example.php`: plantilla de configuración (copiar a `config.php`)

## Seguridad

- `config.php` contiene las credenciales de la base de datos y la contraseña del equipo: está en `.gitignore` y **nunca** debe subirse al repositorio.
- Usa una `APP_PASSWORD` larga y aleatoria, y sirve la herramienta por HTTPS.
- `.htaccess` bloquea el acceso directo a `config.php`, `db.php`, `auth_api.php`, `auth_page.php` y `schema.sql`.
- La contraseña se compara con `hash_equals`, las consultas usan sentencias preparadas (PDO) y los datos se escapan al mostrarlos en pantalla.
- Es una contraseña compartida para el equipo, no cuentas individuales: no la compartas fuera de tu empresa.

## Qué no incluye

Facturación formal, cuentas por cobrar/pagar, retenciones, clasificación contable, pipeline de ventas, soportes adjuntos, carga masiva ni respaldo automático. Es el punto de partida más liviano que sigue siendo útil — lo demás se puede agregar después.

## Licencia

MIT — ver [LICENSE](LICENSE).

---

## English summary

**Control Financiero** is a small, free, Spanish-first financial control tool for small businesses: projects, expenses, income, and a per-project balance summary with Excel export. It runs on ordinary shared hosting (PHP 7.4+ and MySQL, e.g. cPanel) with a single shared team password. New project (December 2026): no downloads, stars or users yet. MIT licensed.
