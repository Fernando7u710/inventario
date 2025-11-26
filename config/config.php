<?php
// Configuración de la aplicación

// Base de datos
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'inventario');
define('DB_PORT', $_ENV['DB_PORT'] ?? 3306);

// Aplicación
define('APP_NAME', 'Sistema de Inventario');
define('APP_URL', 'http://localhost');
define('APP_DEBUG', true);

// Rutas
define('BASE_PATH', dirname(dirname(__FILE__)));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('SRC_PATH', BASE_PATH . '/src');
