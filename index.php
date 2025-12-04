<?php
// index.php

// 1. INICIALIZACIÓN GLOBAL
session_start();
// Autocarga de archivos necesarios para que la lógica de las vistas funcione
// En un proyecto real, usaríamos un autoloader, pero por simplicidad, los incluimos aquí.
require_once 'core/Config.php';
require_once 'core/Database.php'; 

// Modelos (necesarios para el login y dashboard)
require_once 'models/Agente.php';
require_once 'models/Llamada.php';

// El controlador frontal determina qué vista cargar
$view = $_GET['view'] ?? 'dashboard';
$action = $_GET['action'] ?? null;

// ===============================================
// 2. LÓGICA DE ENRUTAMIENTO Y SEGURIDAD
// ===============================================

// Manejo de Logout
if ($view === 'logout') {
    session_destroy();
    // Redirigir al login
    header('Location: index.php?view=login');
    exit();
}

// Redirigir al login si no hay sesión iniciada y no está pidiendo el login
if (!isset($_SESSION['user_id']) && $view !== 'login') {
    $view = 'login';
}

// Array de vistas permitidas (seguridad básica)
$allowed_views = ['login', 'dashboard', 'llamadas'];
if (!in_array($view, $allowed_views)) {
    // Si la vista no existe, cargamos el dashboard por defecto (si está logueado)
    $view = isset($_SESSION['user_id']) ? 'dashboard' : 'login';
}


// ===============================================
// 3. EJECUCIÓN DEL CONTROLADOR/VISTA
// ===============================================

switch ($view) {
    case 'login':
        // Carga la vista de login (contiene su propia lógica de POST)
        include 'views/login.php';
        break;

    case 'dashboard':
        // Carga el panel principal de llamadas
        include 'views/dashboard.php';
        break;

    case 'llamadas':
        // Carga la vista de gestión de llamadas (donde se llama al Facade)
        include 'views/llamadas.php';
        break;

    default:
        // Caso por defecto (debería ser capturado por la seguridad inicial)
        include 'views/dashboard.php';
        break;
}

?>