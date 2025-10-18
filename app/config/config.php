<?php
/**
 * Configuración general de la aplicación
 */

// Iniciar sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Definir constantes
define('BASE_PATH', dirname(dirname(__DIR__)));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');

// Zona horaria
date_default_timezone_set('Europe/Madrid');

// Función para verificar si el usuario está autenticado
function isAuthenticated() {
    return isset($_SESSION['user_id']);
}

// Función para requerir autenticación
function requireAuth() {
    if (!isAuthenticated()) {
        header('Location: /task-manager/public/index.php?action=login');
        exit();
    }
}

// Función para obtener el usuario actual
function getCurrentUser() {
    if (!isAuthenticated()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'],
        'nombre' => $_SESSION['user_nombre'],
        'apellidos' => $_SESSION['user_apellidos']
    ];
}
?>

