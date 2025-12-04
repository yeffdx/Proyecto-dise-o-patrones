<?php
// core/Config.php

// ===================================
// CONFIGURACIÓN DE BASE DE DATOS
// ===================================
// Define constantes para la conexión a la base de datos MySQL (XAMPP por defecto)
define('DB_HOST', 'localhost');
define('DB_NAME', 'callcenter'); // Nombre de la BD que creaste inicialmente
define('DB_USER', 'root');       // Usuario predeterminado de XAMPP
define('DB_PASS', '');           // Contraseña predeterminada de XAMPP (vacía)

// ===================================
// OTRAS CONFIGURACIONES
// ===================================
define('APP_NAME', 'Call Center Manager');
define('BASE_URL', '/callcenter-project/');

// Aquí se pueden añadir constantes para el login (p.ej., clave secreta)