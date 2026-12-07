# Control Financiero — versión esencial (sin marca)

Herramienta simple de control financiero: Proyectos, Gastos, Ingresos y un Resumen
con balance por proyecto, exportable a Excel. Pensada para instalar en cualquier
hosting con PHP + MySQL (cPanel/Bluehosting), lista para ponerle el nombre de
cualquier empresa.

## Instalación (10 minutos)

1. **Base de datos**: en cPanel → MySQL Databases, crea una base de datos y un usuario con todos los privilegios.
2. **Tablas**: en phpMyAdmin → selecciona tu base de datos → pestaña Importar → sube `schema.sql`.
3. **Configuración**: copia `config.example.php` y renómbralo a `config.php`. Rellena:
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` → los datos de tu base de datos.
   - `APP_PASSWORD` → la clave que van a usar para entrar.
   - `APP_NAME` → **el nombre de la empresa que va a usar la herramienta** — aparece en el encabezado y en el título de la pestaña del navegador.
4. **Subir archivos**: sube todo (incluida la carpeta `api/` y el `.htaccess`) a una carpeta en tu hosting.
5. Entra a esa URL, pon la contraseña, y listo.

## Qué incluye

- **Proyectos**: nombre, cliente, estado, presupuesto.
- **Gastos**: proveedor, categoría (texto libre), monto, fecha — se pueden ligar a un proyecto o dejar como "gastos generales".
- **Ingresos**: cliente, monto, fecha, ligado a un proyecto.
- **Resumen**: totales de ingresos/gastos/balance, balance por proyecto, exportación a Excel.
- Contraseña compartida para el equipo.

## Qué NO incluye (a propósito, para mantenerlo simple)

Facturación formal, cuentas por cobrar/pagar, retenciones, clasificación contable,
pipeline de ventas, perfil de cliente, soportes adjuntos (PDF/foto), carga masiva,
respaldo automático. Si en algún momento hace falta algo de esto, se puede agregar
después — esta versión es el punto de partida más liviano posible que sigue siendo
genuinamente útil.

## Personalización para un cliente nuevo

Para ponerle esta herramienta a otra empresa: repite la instalación completa desde
cero (una base de datos por cliente), y en `config.php` cambia `APP_NAME` por el
nombre de esa empresa. Cada instalación es independiente — no comparten datos entre sí.
