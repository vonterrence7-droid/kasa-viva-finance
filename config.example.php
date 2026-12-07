<?php
/**
 * CONFIGURACIÓN — Control Financiero (versión esencial, sin marca)
 *
 * 1. Renombra este archivo a "config.php" (quita el .example)
 * 2. Rellena los valores de abajo con tus datos reales
 * 3. NUNCA subas este archivo a un repositorio público ni lo compartas
 */

// --- Base de datos MySQL (la creas en cPanel > MySQL Databases) ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'nombre_de_tu_base_de_datos');
define('DB_USER', 'usuario_de_tu_base_de_datos');
define('DB_PASS', 'contraseña_de_tu_base_de_datos');

// --- Contraseña compartida para que el equipo entre a la herramienta ---
define('APP_PASSWORD', 'ponle-una-clave-aqui');

// --- Nombre de tu empresa (aparece en el encabezado y en el título de la pestaña) ---
define('APP_NAME', 'Tu Empresa');
